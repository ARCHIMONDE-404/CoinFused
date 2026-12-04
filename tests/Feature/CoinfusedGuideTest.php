<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CoinfusedGuideService;
use App\Support\CoinfusedGuideKnowledgeBase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class CoinfusedGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_user_can_submit_a_recognized_question(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('guide.ask'), [
                'question' => 'How do I add income?',
                'page_context' => 'income.add',
            ])
            ->assertOk()
            ->assertJsonPath('matched', true)
            ->assertJsonPath('topic', 'income.add')
            ->assertJsonPath('links.0.url', '/incomes')
            ->assertJsonStructure(['matched', 'topic', 'answer', 'steps', 'links', 'suggestions']);
    }

    public function test_unknown_question_returns_the_safe_fallback(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('guide.ask'), ['question' => 'Can Coinfused predict stock prices?'])
            ->assertOk()
            ->assertJsonPath('matched', false)
            ->assertJsonPath('topic', null)
            ->assertJsonPath('steps', [])
            ->assertJsonPath('links', [])
            ->assertJsonPath('answer', 'I don\'t have a reliable answer for that yet. I can help with the existing Coinfused pages and features listed below.');
    }

    public function test_empty_and_overly_long_questions_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('guide.ask'), ['question' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('question');

        $this->actingAs($user)
            ->postJson(route('guide.ask'), ['question' => str_repeat('a', 501)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('question');
    }

    public function test_missing_question_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('guide.ask'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('question');
    }

    public function test_non_string_question_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('guide.ask'), ['question' => ['how', 'income']])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('question');
    }

    public function test_invalid_page_context_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('guide.ask'), [
                'question' => 'How do I add income?',
                'page_context' => 'admin.users',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('page_context');
    }

    public function test_non_string_page_context_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('guide.ask'), [
                'question' => 'How do I add income?',
                'page_context' => ['income.add'],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('page_context');
    }

    public function test_unauthenticated_users_cannot_access_the_endpoint(): void
    {
        $this->postJson(route('guide.ask'), ['question' => 'How do I add income?'])
            ->assertUnauthorized();
    }

    public function test_unverified_users_cannot_access_the_endpoint(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->postJson(route('guide.ask'), ['question' => 'How do I add income?'])
            ->assertForbidden();
    }

    public function test_repeated_requests_are_rate_limited(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        for ($request = 0; $request < 20; $request++) {
            $this->postJson(route('guide.ask'), ['question' => 'How do I add income?'])
                ->assertOk();
        }

        $this->postJson(route('guide.ask'), ['question' => 'How do I add income?'])
            ->assertTooManyRequests();
    }

    public function test_returned_links_are_approved_internal_destinations(): void
    {
        $approvedUrls = array_column((new CoinfusedGuideKnowledgeBase)->destinations(), 'url');

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('guide.ask'), [
                'question' => 'How do I add income? https://example.invalid/unsafe',
            ])
            ->assertOk()
            ->assertJsonPath('matched', true)
            ->assertJsonPath('topic', 'income.add');

        $links = $response->json('links');
        $this->assertNotEmpty($links);

        foreach ($links as $link) {
            $this->assertContains($link['url'], $approvedUrls);
            $this->assertStringStartsWith('/', $link['url']);
            $this->assertStringNotContainsString('://', $link['url']);
        }

        $this->assertStringNotContainsString('https://example.invalid/unsafe', $response->getContent());
    }

    public function test_response_does_not_echo_html_or_private_financial_data(): void
    {
        $user = User::factory()->create();
        $user->expenses()->create([
            'item_name' => 'Private expense marker 891204',
            'amount' => 891204.73,
            'expense_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('guide.ask'), [
                'question' => 'How do I view expenses? <script>alert(1)</script> 891204.73',
            ])
            ->assertOk();

        $body = $response->getContent();
        $this->assertStringNotContainsString('<script>', $body);
        $this->assertStringNotContainsString('alert(1)', $body);
        $this->assertStringNotContainsString('Private expense marker', $body);
        $this->assertStringNotContainsString('891204.73', $body);
        $this->assertStringNotContainsString($user->email, $body);
    }

    public function test_unexpected_service_errors_return_a_generic_response(): void
    {
        $this->mock(CoinfusedGuideService::class)
            ->shouldReceive('answer')
            ->once()
            ->andThrow(new RuntimeException('sensitive internal exception details'));

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('guide.ask'), ['question' => 'How do I add income?'])
            ->assertStatus(500)
            ->assertJsonPath('matched', false)
            ->assertJsonPath('topic', null)
            ->assertJsonPath('answer', 'The Coinfused Guide could not process that question. Please try again.')
            ->assertJsonPath('steps', [])
            ->assertJsonPath('links', [])
            ->assertJsonStructure(['matched', 'topic', 'answer', 'steps', 'links', 'suggestions']);

        $this->assertStringNotContainsString('sensitive internal exception details', $response->getContent());
    }
}
