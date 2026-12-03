<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('540.00');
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
