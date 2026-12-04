<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FinancialFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-03 12:00:00', config('app.timezone')));
    }

    // Demo forms tests
    public function test_demo_expenses_form_is_accessible_without_authentication(): void
    {
        $response = $this->get('/demo/expenses');

        $response->assertOk()
            ->assertViewIs('demo.expenses')
            ->assertSee('Add Expense')
            ->assertSee('Groceries')
            ->assertSee('Bills')
            ->assertSee('Transportation')
            ->assertSee('Food')
            ->assertSee('Shopping')
            ->assertSee('Others')
            ->assertSee('Demo mode: This form is for preview only');
    }

    public function test_demo_incomes_form_is_accessible_without_authentication(): void
    {
        $response = $this->get('/demo/incomes');

        $response->assertOk()
            ->assertViewIs('demo.incomes')
            ->assertSee('Add Income')
            ->assertSee('Demo mode: This form is for preview only');
    }

    // Savings withdrawal validation tests
    public function test_savings_withdrawal_exceeding_balance_is_rejected(): void
    {
        $user = User::factory()->create();
        $user->savings()->create(['type' => 'deposit', 'amount' => 100, 'saving_date' => '2026-12-01']);

        $response = $this->actingAs($user)->post('/savings', [
            'type' => 'withdraw',
            'amount' => '150',
            'saving_date' => '2026-12-02',
        ]);

        $response->assertSessionHasErrors([
            'amount' => 'Insufficient savings balance. You cannot withdraw more than your current savings.',
        ]);
        $this->assertDatabaseMissing('savings', [
            'user_id' => $user->id,
            'type' => 'withdraw',
            'amount' => 150,
        ]);
    }

    public function test_savings_withdrawal_equal_to_balance_is_allowed(): void
    {
        $user = User::factory()->create();
        $user->savings()->create(['type' => 'deposit', 'amount' => 100, 'saving_date' => '2026-12-01']);

        $response = $this->actingAs($user)->post('/savings', [
            'type' => 'withdraw',
            'amount' => '100',
            'saving_date' => '2026-12-02',
        ]);

        $response->assertRedirect('/savings');
        $this->assertDatabaseHas('savings', [
            'user_id' => $user->id,
            'type' => 'withdraw',
            'amount' => 100,
        ]);
    }

    public function test_savings_deposit_is_always_allowed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/savings', [
            'type' => 'deposit',
            'amount' => '500',
            'saving_date' => '2026-12-01',
        ]);

        $response->assertRedirect('/savings');
        $this->assertDatabaseHas('savings', [
            'user_id' => $user->id,
            'type' => 'deposit',
            'amount' => 500,
        ]);
    }

    public function test_savings_update_withdrawal_exceeding_balance_is_rejected(): void
    {
        $user = User::factory()->create();
        $saving = $user->savings()->create(['type' => 'deposit', 'amount' => 100, 'saving_date' => '2026-12-01']);

        $response = $this->actingAs($user)->put("/savings/{$saving->id}", [
            'type' => 'withdraw',
            'amount' => '150',
            'saving_date' => '2026-12-02',
        ]);

        $response->assertSessionHasErrors([
            'amount' => 'Insufficient savings balance. You cannot withdraw more than your current savings.',
        ]);
        // Original deposit should remain unchanged
        $this->assertDatabaseHas('savings', [
            'id' => $saving->id,
            'type' => 'deposit',
            'amount' => 100,
        ]);
    }

    public function test_savings_update_changing_deposit_to_withdrawal_validates_against_adjusted_balance(): void
    {
        $user = User::factory()->create();
        $user->savings()->create(['type' => 'deposit', 'amount' => 100, 'saving_date' => '2026-12-01']);
        $saving = $user->savings()->create(['type' => 'deposit', 'amount' => 50, 'saving_date' => '2026-12-02']);
        // Total deposits: 150, no withdrawals. Balance = 150.
        // If we change the 50 deposit to a withdrawal of 120:
        // Adjusted balance = 150 - 50 = 100 (removing the deposit being edited)
        // New withdrawal of 120 > 100 should fail

        $response = $this->actingAs($user)->put("/savings/{$saving->id}", [
            'type' => 'withdraw',
            'amount' => '120',
            'saving_date' => '2026-12-02',
        ]);

        $response->assertSessionHasErrors([
            'amount' => 'Insufficient savings balance. You cannot withdraw more than your current savings.',
        ]);
    }

    public function test_concurrent_withdrawals_cannot_exceed_balance(): void
    {
        $user = User::factory()->create();
        $user->savings()->create(['type' => 'deposit', 'amount' => 100, 'saving_date' => '2026-12-01']);

        // Simulate concurrent withdrawals using database transactions
        // First withdrawal of 60 should succeed
        DB::transaction(function () use ($user) {
            $balance = $user->savings()->lockForUpdate()->get()->reduce(function ($carry, $saving) {
                return $carry + ($saving->type === 'deposit' ? $saving->amount : -$saving->amount);
            }, 0);

            if (60 <= $balance) {
                $user->savings()->create(['type' => 'withdraw', 'amount' => 60, 'saving_date' => '2026-12-02']);
            }
        });

        // Second withdrawal of 60 should fail (balance is now 40)
        $response = $this->actingAs($user)->post('/savings', [
            'type' => 'withdraw',
            'amount' => '60',
            'saving_date' => '2026-12-03',
        ]);

        $response->assertSessionHasErrors([
            'amount' => 'Insufficient savings balance. You cannot withdraw more than your current savings.',
        ]);
    }

    // Remaining money formula tests
    public function test_dashboard_remaining_money_uses_monthly_minus_expenses(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 500]);
        $user->incomes()->create(['source' => 'Salary', 'amount' => 200, 'income_date' => '2026-12-02']);
        $user->expenses()->create(['item_name' => 'Food', 'amount' => 100, 'expense_date' => '2026-12-02']);
        $user->expenses()->create(['item_name' => 'Transport', 'amount' => 50, 'expense_date' => '2026-12-03']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        // remaining = monthly - totalExpenses = 500 - 150 = 350
        $this->assertEquals(350, $response->viewData('remaining'));
        // available = monthly + totalIncome = 500 + 200 = 700 (unchanged)
        $this->assertEquals(700, $response->viewData('available'));
    }

    public function test_dashboard_remaining_money_can_be_negative(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 100]);
        $user->expenses()->create(['item_name' => 'Big expense', 'amount' => 200, 'expense_date' => '2026-12-02']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        // remaining = monthly - totalExpenses = 100 - 200 = -100
        $this->assertEquals(-100, $response->viewData('remaining'));
    }

    public function test_dashboard_shows_exceeded_budget_warning_when_remaining_negative(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 100]);
        $user->expenses()->create(['item_name' => 'Big expense', 'amount' => 200, 'expense_date' => '2026-12-02']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('You have exceeded your monthly budget.');
    }

    public function test_dashboard_does_not_show_exceeded_budget_warning_when_remaining_positive(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 500]);
        $user->expenses()->create(['item_name' => 'Food', 'amount' => 100, 'expense_date' => '2026-12-02']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertDontSee('You have exceeded your monthly budget.');
    }

    public function test_money_summary_shows_remaining_money_consistently(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 500]);
        $user->incomes()->create(['source' => 'Salary', 'amount' => 200, 'income_date' => '2026-12-02']);
        $user->expenses()->create(['item_name' => 'Food', 'amount' => 100, 'expense_date' => '2026-12-02']);
        $user->expenses()->create(['item_name' => 'Transport', 'amount' => 50, 'expense_date' => '2026-12-03']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Remaining Money')
            ->assertSee('350.00'); // 500 - 150 = 350
    }

    public function test_money_summary_shows_negative_remaining_money(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 100]);
        $user->expenses()->create(['item_name' => 'Big expense', 'amount' => 200, 'expense_date' => '2026-12-02']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('-100.00'); // 100 - 200 = -100
    }

    // Demo form cross-link tests
    public function test_demo_expenses_form_links_to_demo_incomes(): void
    {
        $response = $this->get('/demo/expenses');

        $response->assertOk()
            ->assertSee('Add Income (Demo)')
            ->assertSee(route('demo.incomes'));
    }

    public function test_demo_incomes_form_links_to_demo_expenses(): void
    {
        $response = $this->get('/demo/incomes');

        $response->assertOk()
            ->assertSee('Add Expense (Demo)')
            ->assertSee(route('demo.expenses'));
    }

    // Print Preview remaining money formula tests
    public function test_print_preview_remaining_money_uses_monthly_minus_expenses(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 500]);
        $user->incomes()->create(['source' => 'Salary', 'amount' => 200, 'income_date' => '2026-12-02']);
        $user->expenses()->create(['item_name' => 'Food', 'amount' => 100, 'expense_date' => '2026-12-02']);
        $user->expenses()->create(['item_name' => 'Transport', 'amount' => 50, 'expense_date' => '2026-12-03']);
        $user->savings()->create(['type' => 'deposit', 'amount' => 50, 'saving_date' => '2026-12-02']);

        $response = $this->actingAs($user)->get('/print-preview?category=summary&period=monthly');

        $response->assertOk();
        // remaining = monthlyMoney - totalExpenses = 500 - 150 = 350
        // NOT: (monthlyMoney + totalIncome) - totalExpenses - netSavings
        $this->assertEquals(350, $response->viewData('summary')['remaining']);
        // available = monthlyMoney + totalIncome = 500 + 200 = 700 (unchanged for display)
        $this->assertEquals(700, $response->viewData('summary')['available']);
        // netSavings still calculated for display
        $this->assertEquals(50, $response->viewData('summary')['netSavings']);
    }

    public function test_print_preview_remaining_money_can_be_negative(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 100]);
        $user->expenses()->create(['item_name' => 'Big expense', 'amount' => 200, 'expense_date' => '2026-12-02']);

        $response = $this->actingAs($user)->get('/print-preview?category=summary&period=monthly');

        $response->assertOk();
        // remaining = monthlyMoney - totalExpenses = 100 - 200 = -100
        $this->assertEquals(-100, $response->viewData('summary')['remaining']);
    }

    public function test_print_preview_remaining_money_excludes_income_and_savings(): void
    {
        $user = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-12-01', 'amount' => 500]);
        $user->incomes()->create(['source' => 'Salary', 'amount' => 1000, 'income_date' => '2026-12-02']); // Large income
        $user->expenses()->create(['item_name' => 'Food', 'amount' => 100, 'expense_date' => '2026-12-02']);
        $user->savings()->create(['type' => 'deposit', 'amount' => 200, 'saving_date' => '2026-12-02']); // Large savings deposit

        $response = $this->actingAs($user)->get('/print-preview?category=summary&period=monthly');

        $response->assertOk();
        // remaining = monthlyMoney - totalExpenses = 500 - 100 = 400
        // Income (1000) and savings deposit (200) should NOT affect remaining
        $this->assertEquals(400, $response->viewData('summary')['remaining']);
    }
}