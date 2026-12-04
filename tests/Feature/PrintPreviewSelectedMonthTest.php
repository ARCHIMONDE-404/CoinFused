<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PrintPreviewSelectedMonthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-03 12:00:00', config('app.timezone')));
    }

    public function test_dashboard_print_menu_passes_the_loaded_month_to_all_three_options(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/dashboard?month=2025-05')
            ->assertOk()
            ->assertSee('category=expenses&amp;month=2025-05', false)
            ->assertSee('category=income&amp;month=2025-05', false)
            ->assertSee('category=summary&amp;month=2025-05', false)
            ->assertDontSee('Print Dashboard');
    }

    #[DataProvider('reportCategories')]
    public function test_print_options_use_a_selected_past_month_and_only_the_current_users_records(string $category): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2025-05-01', 'amount' => 500]);
        $user->incomes()->create(['source' => 'Selected May income', 'amount' => 100, 'income_date' => '2025-05-15']);
        $user->incomes()->create(['source' => 'Outside May income', 'amount' => 900, 'income_date' => '2025-06-01']);
        $otherUser->incomes()->create(['source' => 'Other user income', 'amount' => 700, 'income_date' => '2025-05-15']);
        $user->expenses()->create(['item_name' => 'Selected May expense', 'amount' => 40, 'expense_date' => '2025-05-20']);
        $user->expenses()->create(['item_name' => 'Outside May expense', 'amount' => 300, 'expense_date' => '2025-04-30']);

        $response = $this->actingAs($user)->get('/print-preview?category='.$category.'&month=2025-05');

        $response->assertOk()
            ->assertSee('May 2025')
            ->assertDontSee('Outside May income')
            ->assertDontSee('Other user income')
            ->assertDontSee('Outside May expense');
        $this->assertSame(['start' => '2025-05-01', 'end' => '2025-05-31'], $response->viewData('range'));
        $this->assertSame('2025-05', $response->viewData('month'));

        if ($category === 'income') {
            $response->assertSee('Selected May income');
            $this->assertSame(['Selected May income'], $response->viewData('incomes')->pluck('source')->all());
        } elseif ($category === 'expenses') {
            $response->assertSee('Selected May expense');
            $this->assertSame(['Selected May expense'], $response->viewData('expenses')->pluck('item_name')->all());
        } else {
            $this->assertSame(['Selected May income'], $response->viewData('incomes')->pluck('source')->all());
            $this->assertSame(['Selected May expense'], $response->viewData('expenses')->pluck('item_name')->all());
            $this->assertSame(500.0, $response->viewData('summary')['monthlyMoney']);
        }
    }

    public static function reportCategories(): array
    {
        return [
            'expenses' => ['expenses'],
            'income' => ['income'],
            'money summary' => ['summary'],
        ];
    }

    public function test_print_preview_uses_the_current_month_when_no_month_is_provided(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 350]);

        $response = $this->actingAs($user)->get('/print-preview?category=summary');

        $response->assertOk()->assertSee('December 2026');
        $this->assertSame('2026-12', $response->viewData('month'));
        $this->assertSame(['start' => '2026-12-01', 'end' => '2026-12-31'], $response->viewData('range'));
        $this->assertSame(350.0, $response->viewData('summary')['monthlyMoney']);
    }

    public function test_print_preview_shows_an_empty_selected_month_without_other_month_records(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 350]);
        $user->incomes()->create(['source' => 'December income', 'amount' => 100, 'income_date' => '2026-12-02']);
        $user->expenses()->create(['item_name' => 'December expense', 'amount' => 50, 'expense_date' => '2026-12-02']);

        $response = $this->actingAs($user)->get('/print-preview?category=income&month=2026-08');

        $response->assertOk()
            ->assertSee('August 2026')
            ->assertSee('No income in this period.')
            ->assertDontSee('December income');
        $this->assertSame(['start' => '2026-08-01', 'end' => '2026-08-31'], $response->viewData('range'));
        $this->assertCount(0, $response->viewData('incomes'));
    }

    #[DataProvider('invalidMonths')]
    public function test_print_preview_falls_back_to_the_current_month_for_invalid_month_values(string $month): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/print-preview?category=summary&month='.urlencode($month));

        $response->assertOk()->assertSee('December 2026');
        $this->assertSame('2026-12', $response->viewData('month'));
        $this->assertSame(['start' => '2026-12-01', 'end' => '2026-12-31'], $response->viewData('range'));
    }

    public static function invalidMonths(): array
    {
        return [
            'missing leading zero' => ['2026-1'],
            'month too high' => ['2026-13'],
            'month zero' => ['2026-00'],
            'month name' => ['December'],
            'year zero' => ['0000-01'],
        ];
    }

    public function test_non_monthly_reporting_periods_keep_their_existing_date_range(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/print-preview?category=summary&period=weekly&month=2025-05');

        $response->assertOk();
        $this->assertSame('weekly', $response->viewData('period'));
        $this->assertSame(['start' => '2026-11-30', 'end' => '2026-12-03'], $response->viewData('range'));
    }
}
