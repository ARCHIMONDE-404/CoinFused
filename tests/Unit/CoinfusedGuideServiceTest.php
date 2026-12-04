<?php

namespace Tests\Unit;

use App\Services\CoinfusedGuideService;
use App\Support\CoinfusedGuideKnowledgeBase;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CoinfusedGuideServiceTest extends TestCase
{
    private CoinfusedGuideService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new CoinfusedGuideService(new CoinfusedGuideKnowledgeBase);
    }

    public function test_it_matches_a_recognized_question_and_returns_steps_suggestions_and_a_link(): void
    {
        $response = $this->service->answer('How do I add income?');

        self::assertTrue($response['matched']);
        self::assertSame('income.add', $response['topic']);
        self::assertNotSame([], $response['steps']);
        self::assertNotSame([], $response['suggestions']);
        self::assertSame([
            ['label' => 'Add Income', 'url' => '/incomes'],
        ], $response['links']);
    }

    #[DataProvider('wordingVariants')]
    public function test_different_wording_matches_the_same_topic(string $question, string $expectedTopic): void
    {
        $response = $this->service->answer($question);

        self::assertTrue($response['matched']);
        self::assertSame($expectedTopic, $response['topic']);
    }

    public static function wordingVariants(): array
    {
        return [
            'record income wording' => ['Where do I record income?', 'income.add'],
            'income source wording' => ['How do I record money coming in?', 'income.add'],
            'view expenses wording' => ['Where are my expense entries?', 'expenses.view'],
            'monthly amount wording' => ['Where do I set my monthly amount?', 'monthly_money'],
            'verification wording' => ['My email code expired', 'email_verification'],
            'dark appearance wording' => ['How can I switch to dark mode?', 'profile_settings'],
        ];
    }

    public function test_unknown_question_returns_a_useful_fallback(): void
    {
        $response = $this->service->answer('Can Coinfused predict next year\'s stock prices?');

        self::assertFalse($response['matched']);
        self::assertNull($response['topic']);
        self::assertSame('I don\'t have a reliable answer for that yet. I can help with the existing Coinfused pages and features listed below.', $response['answer']);
        self::assertSame([], $response['steps']);
        self::assertSame([], $response['links']);
        self::assertNotSame([], $response['suggestions']);
    }

    public function test_empty_question_prompts_the_user_to_type_a_question(): void
    {
        $response = $this->service->answer(" \n\t ");

        self::assertFalse($response['matched']);
        self::assertNull($response['topic']);
        self::assertSame('Please type a question about using Coinfused.', $response['answer']);
        self::assertSame([], $response['steps']);
        self::assertSame([], $response['links']);
    }

    public function test_page_context_alone_never_creates_a_match(): void
    {
        $withoutContext = $this->service->answer('How do I use this?');
        $withContext = $this->service->answer('How do I use this?', 'savings');

        self::assertFalse($withoutContext['matched']);
        self::assertFalse($withContext['matched']);
    }

    public function test_context_can_change_the_selected_topic_only_when_the_question_matches_both(): void
    {
        $question = 'Add income and add expense';

        $withoutContext = $this->service->answer($question);
        $incomeContext = $this->service->answer($question, 'income.add');
        $expenseContext = $this->service->answer($question, 'expenses.add');

        self::assertSame('expenses.add', $withoutContext['topic']);
        self::assertSame('income.add', $incomeContext['topic']);
        self::assertSame('expenses.add', $expenseContext['topic']);
    }

    public function test_unrelated_page_context_does_not_override_a_single_valid_question_match(): void
    {
        $response = $this->service->answer('How do I add income?', 'expenses.add');

        self::assertSame('income.add', $response['topic']);
    }

    public function test_ambiguous_and_unrelated_questions_fall_back_instead_of_matching_a_common_word(): void
    {
        foreach ([
            'My savings account at another bank was locked.',
            'The dashboard kitten looks purple.',
            'A registered transaction is missing from my statement.',
            'What does the word income mean in accounting?',
        ] as $question) {
            self::assertFalse($this->service->answer($question)['matched'], $question);
        }
    }

    public function test_phrase_matching_respects_word_boundaries(): void
    {
        self::assertSame('income.add', $this->service->answer('Please ADD income today!')['topic']);
        self::assertFalse($this->service->answer('preadd income')['matched']);
    }

    public function test_all_returned_links_are_from_the_fixed_internal_destination_list(): void
    {
        $knowledgeBase = new CoinfusedGuideKnowledgeBase;
        $approvedUrls = array_column($knowledgeBase->destinations(), 'url');

        foreach ($knowledgeBase->topics() as $topic) {
            foreach ($topic['destinations'] as $destinationKey) {
                self::assertArrayHasKey($destinationKey, $knowledgeBase->destinations());
            }
        }

        foreach ($knowledgeBase->topics() as $topic) {
            foreach ($topic['keywords'] as $keyword) {
                $response = $this->service->answer($keyword);

                foreach ($response['links'] as $link) {
                    self::assertContains($link['url'], $approvedUrls);
                    self::assertStringStartsWith('/', $link['url']);
                    self::assertStringNotContainsString('://', $link['url']);
                }
            }
        }
    }

    public function test_every_approved_destination_resolves_to_an_existing_authenticated_route(): void
    {
        $destinations = (new CoinfusedGuideKnowledgeBase)->destinations();
        $routes = app('router')->getRoutes();

        foreach ($destinations as $destination) {
            $route = $routes->match(Request::create($destination['url'], 'GET'));

            self::assertContains('auth', $route->gatherMiddleware(), $destination['url'].' must require authentication.');

            if (in_array($route->uri(), [
                'dashboard', 'expenses', 'expenses/list', 'incomes', 'incomes/list',
                'savings', 'monthly-money', 'print-preview',
            ], true)) {
                self::assertContains('verified', $route->gatherMiddleware(), $destination['url'].' must require verification.');
            }
        }
    }

    public function test_auth_help_topics_do_not_link_to_guest_only_or_verified_user_redirect_pages(): void
    {
        foreach ([
            'How do I create an account?',
            'How do I sign in?',
            'How do I verify my email?',
            'How do I reset my password?',
        ] as $question) {
            $response = $this->service->answer($question);

            self::assertSame([], $response['links']);

            foreach ($response['links'] as $link) {
                self::assertNotContains(parse_url($link['url'], PHP_URL_PATH), [
                    '/login', '/register', '/forgot-password', '/verify-email',
                ]);
            }
        }
    }

    public function test_savings_help_does_not_claim_that_excessive_withdrawals_are_prevented(): void
    {
        $response = $this->service->answer('Can I withdraw savings?');

        self::assertSame('savings', $response['topic']);
        self::assertStringContainsString('does not check', $response['answer']);
    }

    public function test_personal_financial_values_are_not_read_or_echoed_in_answers(): void
    {
        $privateLookingValue = '987654.32';
        $response = $this->service->answer("What is my income balance {$privateLookingValue}?");

        self::assertFalse($response['matched']);
        self::assertStringNotContainsString($privateLookingValue, $response['answer']);
        self::assertStringNotContainsString($privateLookingValue, json_encode($response, JSON_THROW_ON_ERROR));
    }

    public function test_unrecognized_user_input_is_not_echoed_as_html(): void
    {
        $input = '<script>alert("hello")</script>';
        $response = $this->service->answer($input);

        self::assertFalse($response['matched']);
        self::assertStringNotContainsString($input, $response['answer']);
        self::assertStringNotContainsString('<script>', $response['answer']);
        self::assertStringNotContainsString('alert("hello")', $response['answer']);
    }

    public function test_representative_answer_text_uses_valid_utf8_and_plain_apostrophes(): void
    {
        $response = $this->service->answer('dashboard');

        self::assertTrue(mb_check_encoding($response['answer'], 'UTF-8'));
        self::assertStringContainsString("month's Monthly Money", $response['answer']);
        self::assertStringNotContainsString(hex2bin('c3a2e282ace284a2'), $response['answer']);
        self::assertStringNotContainsString(hex2bin('c383'), $response['answer']);
    }

    public function test_response_always_uses_the_documented_structured_shape(): void
    {
        $response = $this->service->answer('Show my expense list');

        self::assertSame(
            ['matched', 'topic', 'answer', 'steps', 'links', 'suggestions'],
            array_keys($response)
        );
    }
}
