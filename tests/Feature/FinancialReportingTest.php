<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\ReportingPeriod;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FinancialReportingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-03 12:00:00', config('app.timezone')));
    }

    public function test_income_add_form_and_filtered_list_have_separate_routes(): void
    {
        $user = User::factory()->create();
        $user->incomes()->create(['source' => 'Current week', 'amount' => 25, 'income_date' => '2026-12-01']);

        $this->actingAs($user)
            ->get('/incomes')
            ->assertOk()
            ->assertSee('Add Income')
            ->assertDontSee('Income List');

        $this->actingAs($user)
            ->get('/incomes/list?period=weekly')
            ->assertOk()
            ->assertSee('Current week')
            ->assertSee('Total Income')
            ->assertSee('25.00')
            ->assertDontSee('window.print()', false);
    }

    public function test_income_list_filters_by_current_week_and_current_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->incomes()->create(['source' => 'Monday', 'amount' => 20, 'income_date' => '2026-11-30']);
        $user->incomes()->create(['source' => 'Sunday before week', 'amount' => 500, 'income_date' => '2026-11-29']);
        $otherUser->incomes()->create(['source' => 'Other user', 'amount' => 700, 'income_date' => '2026-12-01']);

        $this->actingAs($user)
            ->get('/incomes/list?period=weekly')
            ->assertOk()
            ->assertSee('Monday')
            ->assertDontSee('Sunday before week')
            ->assertDontSee('Other user')
            ->assertSee('20.00');
    }

    public function test_default_reporting_period_still_ends_today_when_no_anchor_is_selected(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/expenses/list?period=monthly')
            ->assertOk();

        $this->assertNull($response->viewData('anchorDate'));
        $this->assertSame([
            'start' => '2026-12-01',
            'end' => '2026-12-03',
        ], $response->viewData('range'));
    }

    #[DataProvider('anchoredReportingPeriods')]
    public function test_anchored_reporting_periods_cover_complete_past_and_future_periods(
        string $period,
        string $anchorDate,
        string $expectedStart,
        string $expectedEnd,
    ): void {
        $range = app(ReportingPeriod::class)->bounds($period, $anchorDate);

        $this->assertSame([
            'start' => $expectedStart,
            'end' => $expectedEnd,
        ], $range);
    }

    public static function anchoredReportingPeriods(): array
    {
        return [
            'future week includes both week boundaries' => ['weekly', '2027-01-13', '2027-01-11', '2027-01-17'],
            'future month includes both month boundaries' => ['monthly', '2027-01-15', '2027-01-01', '2027-01-31'],
            'future three months end in the anchor month' => ['three_months', '2027-01-15', '2026-11-01', '2027-01-31'],
            'future six months end in the anchor month' => ['six_months', '2027-01-15', '2026-08-01', '2027-01-31'],
            'future year ends in the anchor month' => ['one_year', '2027-01-15', '2026-02-01', '2027-01-31'],
            'past month includes both month boundaries' => ['monthly', '2026-10-12', '2026-10-01', '2026-10-31'],
        ];
    }

    public function test_future_expense_and_income_dates_can_be_saved_and_listed_with_correct_totals(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)->post('/expenses', [
            'item_name' => 'Future expense at start',
            'category' => 'Groceries',
            'amount' => '12.50',
            'expense_date' => '2027-01-01',
        ])->assertRedirect(route('expenses.create', absolute: false));
        $this->actingAs($user)->post('/expenses', [
            'item_name' => 'Future expense at end',
            'category' => 'Bills',
            'amount' => '7.50',
            'expense_date' => '2027-01-31',
        ])->assertRedirect(route('expenses.create', absolute: false));
        $this->actingAs($user)->post('/incomes', [
            'source' => 'Future income at start',
            'amount' => '100.00',
            'income_date' => '2027-01-01',
        ])->assertRedirect(route('incomes.create', absolute: false));
        $this->actingAs($user)->post('/incomes', [
            'source' => 'Future income at end',
            'amount' => '50.00',
            'income_date' => '2027-01-31',
        ])->assertRedirect(route('incomes.create', absolute: false));

        $this->assertDatabaseHas('expenses', [
            'user_id' => $user->id,
            'item_name' => 'Future expense at start',
            'expense_date' => '2027-01-01',
        ]);
        $this->assertDatabaseHas('incomes', [
            'user_id' => $user->id,
            'source' => 'Future income at end',
            'income_date' => '2027-01-31',
        ]);

        $otherUser->expenses()->create(['item_name' => 'Other user future expense', 'amount' => 500, 'expense_date' => '2027-01-15']);
        $otherUser->incomes()->create(['source' => 'Other user future income', 'amount' => 600, 'income_date' => '2027-01-15']);
        $user->expenses()->create(['item_name' => 'Outside selected month', 'amount' => 900, 'expense_date' => '2027-02-01']);
        $user->incomes()->create(['source' => 'Outside selected month', 'amount' => 800, 'income_date' => '2027-02-01']);

        $expenseResponse = $this->actingAs($user)
            ->get('/expenses/list?period=monthly&anchor_date=2027-01-15')
            ->assertOk()
            ->assertSee('Future expense at start')
            ->assertSee('Future expense at end')
            ->assertDontSee('Other user future expense')
            ->assertDontSee('Outside selected month');
        $incomeResponse = $this->actingAs($user)
            ->get('/incomes/list?period=monthly&anchor_date=2027-01-15')
            ->assertOk()
            ->assertSee('Future income at start')
            ->assertSee('Future income at end')
            ->assertDontSee('Other user future income')
            ->assertDontSee('Outside selected month');

        $this->assertEquals(20, $expenseResponse->viewData('total'));
        $this->assertEquals(150, $incomeResponse->viewData('total'));
        $this->assertSame('2027-01-01', $expenseResponse->viewData('range')['start']);
        $this->assertSame('2027-01-31', $expenseResponse->viewData('range')['end']);
        $this->assertSame('2027-01-15', $expenseResponse->viewData('anchorDate'));
    }

    public function test_past_month_anchor_filters_both_lists_to_the_complete_month(): void
    {
        $user = User::factory()->create();
        $user->expenses()->create(['item_name' => 'Past month start', 'amount' => 12, 'expense_date' => '2026-10-01']);
        $user->expenses()->create(['item_name' => 'Past month end', 'amount' => 13, 'expense_date' => '2026-10-31']);
        $user->expenses()->create(['item_name' => 'Before past month', 'amount' => 400, 'expense_date' => '2026-09-30']);
        $user->incomes()->create(['source' => 'Past month start', 'amount' => 40, 'income_date' => '2026-10-01']);
        $user->incomes()->create(['source' => 'Past month end', 'amount' => 60, 'income_date' => '2026-10-31']);
        $user->incomes()->create(['source' => 'After past month', 'amount' => 900, 'income_date' => '2026-11-01']);

        $expenses = $this->actingAs($user)->get('/expenses/list?period=monthly&anchor_date=2026-10-15')->assertOk();
        $incomes = $this->actingAs($user)->get('/incomes/list?period=monthly&anchor_date=2026-10-15')->assertOk();

        $expenses->assertSee('Past month start')->assertSee('Past month end')->assertDontSee('Before past month');
        $incomes->assertSee('Past month start')->assertSee('Past month end')->assertDontSee('After past month');
        $this->assertEquals(25, $expenses->viewData('total'));
        $this->assertEquals(100, $incomes->viewData('total'));
    }

    public function test_future_weekly_print_preview_uses_full_selected_week_and_user_scoped_totals(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->incomes()->create(['source' => 'Week start', 'amount' => 10, 'income_date' => '2027-01-11']);
        $user->incomes()->create(['source' => 'Week end', 'amount' => 20, 'income_date' => '2027-01-17']);
        $user->incomes()->create(['source' => 'After week', 'amount' => 300, 'income_date' => '2027-01-18']);
        $otherUser->incomes()->create(['source' => 'Other user in week', 'amount' => 400, 'income_date' => '2027-01-13']);

        $response = $this->actingAs($user)
            ->get('/print-preview?category=income&period=weekly&anchor_date=2027-01-13')
            ->assertOk()
            ->assertSee('Week start')
            ->assertSee('Week end')
            ->assertDontSee('After week')
            ->assertDontSee('Other user in week');

        $this->assertSame(['start' => '2027-01-11', 'end' => '2027-01-17'], $response->viewData('range'));
        $this->assertEquals(30, $response->viewData('totalIncome'));
    }

    public function test_future_month_money_summary_keeps_the_existing_monthly_money_calculation(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2027-01-01', 'amount' => 400]);
        $user->incomes()->create(['source' => 'Future January income', 'amount' => 100, 'income_date' => '2027-01-10']);
        $user->expenses()->create(['item_name' => 'Future January expense', 'amount' => 25, 'expense_date' => '2027-01-20']);

        $response = $this->actingAs($user)
            ->get('/print-preview?category=summary&period=monthly&anchor_date=2027-01-15')
            ->assertOk()
            ->assertSee('400.00')
            ->assertSee('100.00')
            ->assertSee('25.00');

        $this->assertSame(['start' => '2027-01-01', 'end' => '2027-01-31'], $response->viewData('range'));
        $this->assertEquals(400, $response->viewData('summary')['monthlyMoney']);
        $this->assertEquals(100, $response->viewData('summary')['totalIncome']);
        $this->assertEquals(25, $response->viewData('summary')['totalExpenses']);
    }

    public function test_expense_list_filters_records_and_calculates_total(): void
    {
        $user = User::factory()->create();
        $user->expenses()->create(['item_name' => 'Groceries', 'amount' => 40, 'expense_date' => '2026-10-15']);
        $user->expenses()->create(['item_name' => 'Old expense', 'amount' => 90, 'expense_date' => '2026-09-30']);

        $this->actingAs($user)
            ->get('/expenses/list?period=three_months')
            ->assertOk()
            ->assertSee('Groceries')
            ->assertDontSee('Old expense')
            ->assertSee('Total Expenses')
            ->assertSee('40.00')
            ->assertDontSee('window.print()', false);
    }

    public function test_print_preview_contains_only_the_selected_filtered_category(): void
    {
        $user = User::factory()->create();
        $user->incomes()->create(['source' => 'Included income', 'amount' => 30, 'income_date' => '2026-12-02']);
        $user->incomes()->create(['source' => 'Older income', 'amount' => 400, 'income_date' => '2026-11-01']);
        $user->expenses()->create(['item_name' => 'Never in income print', 'amount' => 50, 'expense_date' => '2026-12-02']);

        $this->actingAs($user)
            ->get('/print-preview?category=income&period=monthly')
            ->assertOk()
            ->assertSee('Included income')
            ->assertDontSee('Older income')
            ->assertDontSee('Never in income print')
            ->assertSee('window.print()', false)
            ->assertSee('Print');
    }

    public function test_money_summary_uses_period_income_expense_savings_and_monthly_money(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 500]);
        $user->incomes()->create(['source' => 'Pay', 'amount' => 100, 'income_date' => '2026-12-02']);
        $user->expenses()->create(['item_name' => 'Food', 'amount' => 40, 'expense_date' => '2026-12-02']);
        $user->savings()->create(['type' => 'deposit', 'amount' => 20, 'saving_date' => '2026-12-02']);

        $this->actingAs($user)
            ->get('/print-preview?category=summary&period=monthly')
            ->assertOk()
            ->assertSee('Monthly money set')
            ->assertSee('500.00')
            ->assertSee('100.00')
            ->assertSee('40.00')
            ->assertSee('20.00')
            ->assertSee('600.00')
            ->assertSee('460.00');
    }

    public function test_weekly_money_summary_prorates_monthly_money_within_a_single_month(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-10 12:00:00', config('app.timezone')));
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 310]);

        $response = $this->actingAs($user)->get('/print-preview?category=summary&period=weekly');

        $response->assertOk()
            ->assertSee('Prorated monthly money')
            ->assertSee('based on the number of days in that month covered by this report period')
            ->assertSee('40.00')
            ->assertDontSee('Monthly money set');
        $this->assertEquals(40, $response->viewData('summary')['monthlyMoney']);
    }

    public function test_weekly_money_summary_prorates_each_month_when_the_week_crosses_a_boundary(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-11-01', 'amount' => 300]);
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 310]);
        $otherUser->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 3100]);

        $response = $this->actingAs($user)->get('/print-preview?category=summary&period=weekly');

        // The report spans Nov 30 (1/30 of November) and Dec 1–3 (3/31 of December).
        $response->assertOk()
            ->assertSee('Prorated monthly money')
            ->assertSee('40.00')
            ->assertDontSee('Monthly money set');
        $this->assertEquals(40, $response->viewData('summary')['monthlyMoney']);
    }

    public function test_monthly_money_summary_keeps_the_full_monthly_amount_and_label(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 500]);

        $response = $this->actingAs($user)->get('/print-preview?category=summary&period=monthly');

        $response->assertOk()
            ->assertSee('Monthly money set')
            ->assertSee('500.00')
            ->assertDontSee('Prorated monthly money');
        $this->assertEquals(500, $response->viewData('summary')['monthlyMoney']);
    }

    public function test_shared_header_print_menu_has_three_report_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/incomes')
            ->assertOk()
            ->assertSee('Open print options')
            ->assertSee('Expenses')
            ->assertSee('Income')
            ->assertSee('Money Summary');
    }
}
