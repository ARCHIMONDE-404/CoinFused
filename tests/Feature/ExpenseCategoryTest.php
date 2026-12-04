<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_expense_requires_and_saves_one_of_the_six_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/expenses')
            ->assertOk()
            ->assertSee('Select category')
            ->assertSee('Groceries')
            ->assertSee('Bills')
            ->assertSee('Transportation')
            ->assertSee('Food')
            ->assertSee('Shopping')
            ->assertSee('Others');

        $this->actingAs($user)
            ->post('/expenses', [
                'item_name' => 'Market trip',
                'amount' => '24.50',
                'expense_date' => '2026-12-03',
            ])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseCount('expenses', 0);

        $this->actingAs($user)
            ->post('/expenses', [
                'item_name' => 'Market trip',
                'category' => 'Groceries',
                'amount' => '24.50',
                'expense_date' => '2026-12-03',
            ])
            ->assertRedirect(route('expenses.create', absolute: false));

        $this->assertDatabaseHas('expenses', [
            'user_id' => $user->id,
            'item_name' => 'Market trip',
            'category' => 'Groceries',
            'amount' => '24.50',
        ]);
    }

    public function test_invalid_category_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/expenses', [
                'item_name' => 'Unapproved item',
                'category' => 'Utilities',
                'amount' => '10.00',
                'expense_date' => '2026-12-03',
            ])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_editing_an_expense_can_change_its_category(): void
    {
        $user = User::factory()->create();
        $expense = $user->expenses()->create([
            'item_name' => 'Train fare',
            'category' => 'Transportation',
            'amount' => '5.00',
            'expense_date' => '2026-12-03',
        ]);

        $this->actingAs($user)
            ->get(route('expenses.edit', $expense->id))
            ->assertOk()
            ->assertSee('Transportation');

        $this->actingAs($user)
            ->put(route('expenses.update', $expense->id), [
                'item_name' => $expense->item_name,
                'category' => 'Food',
                'amount' => '5.00',
                'expense_date' => '2026-12-03',
            ])
            ->assertRedirect(route('expenses.create', absolute: false));

        $this->assertDatabaseHas('expenses', [
            'id' => $expense->id,
            'category' => 'Food',
        ]);
    }

    public function test_legacy_expenses_remain_uncategorized_and_totals_reconcile(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->expenses()->create(['item_name' => 'Market', 'category' => 'Groceries', 'amount' => '10.25', 'expense_date' => '2026-12-01']);
        $user->expenses()->create(['item_name' => 'Lunch', 'category' => 'Food', 'amount' => '5.25', 'expense_date' => '2026-12-02']);
        $legacyExpense = $user->expenses()->create(['item_name' => 'Old record', 'amount' => '2.00', 'expense_date' => '2026-12-03']);
        $otherUser->expenses()->create(['item_name' => 'Private record', 'category' => 'Groceries', 'amount' => '100.00', 'expense_date' => '2026-12-02']);

        $response = $this->actingAs($user)
            ->get('/expenses/list?period=monthly&anchor_date=2026-12-03')
            ->assertOk()
            ->assertSee('Market')
            ->assertSee('Groceries')
            ->assertSee('Food')
            ->assertSee('Uncategorized')
            ->assertDontSee('Private record');

        $this->assertNull($legacyExpense->fresh()->category);
        $this->assertEquals(17.50, $response->viewData('total'));
        $this->assertEquals([
            'Groceries' => 10.25,
            'Food' => 5.25,
            'Uncategorized' => 2.00,
        ], $response->viewData('categoryTotals'));
        $this->assertEquals($response->viewData('total'), array_sum($response->viewData('categoryTotals')));
    }

    public function test_expense_print_preview_and_money_summary_include_user_scoped_category_totals(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->expenses()->create(['item_name' => 'Bus fare', 'category' => 'Transportation', 'amount' => '8.00', 'expense_date' => '2026-12-02']);
        $user->expenses()->create(['item_name' => 'Electric bill', 'category' => 'Bills', 'amount' => '42.00', 'expense_date' => '2026-12-03']);
        $otherUser->expenses()->create(['item_name' => 'Other user expense', 'category' => 'Bills', 'amount' => '999.00', 'expense_date' => '2026-12-03']);

        $expensePreview = $this->actingAs($user)
            ->get('/print-preview?category=expenses&period=monthly&anchor_date=2026-12-03')
            ->assertOk()
            ->assertSee('Transportation')
            ->assertSee('Bills')
            ->assertDontSee('Other user expense');

        $summaryPreview = $this->actingAs($user)
            ->get('/print-preview?category=summary&period=monthly&anchor_date=2026-12-03')
            ->assertOk()
            ->assertSee('Expenses by category')
            ->assertSee('Transportation')
            ->assertSee('Bills')
            ->assertDontSee('Other user expense');

        $totals = $summaryPreview->viewData('expenseCategoryTotals');
        $this->assertEquals(50, $expensePreview->viewData('totalExpenses'));
        $this->assertEquals($expensePreview->viewData('totalExpenses'), array_sum($totals));
        $this->assertEquals(50, $summaryPreview->viewData('summary')['totalExpenses']);
    }

    public function test_dashboard_shows_category_breakdown_without_exposing_other_users(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->expenses()->create(['item_name' => 'Weekly groceries', 'category' => 'Groceries', 'amount' => '30.00', 'expense_date' => '2026-12-02']);
        $otherUser->expenses()->create(['item_name' => 'Other user groceries', 'category' => 'Groceries', 'amount' => '500.00', 'expense_date' => '2026-12-02']);

        $response = $this->actingAs($user)
            ->get('/dashboard?month=2026-12')
            ->assertOk()
            ->assertSee('Expenses by category')
            ->assertSee('Groceries')
            ->assertSee('30.00')
            ->assertDontSee('Other user groceries');

        $this->assertSame(['Groceries' => 30.0], $response->viewData('expenseCategoryTotals'));
    }

    public function test_user_cannot_edit_another_users_expense_category(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $expense = $otherUser->expenses()->create([
            'item_name' => 'Private expense',
            'category' => 'Bills',
            'amount' => '12.00',
            'expense_date' => '2026-12-03',
        ]);

        $this->actingAs($user)
            ->put(route('expenses.update', $expense->id), [
                'item_name' => 'Changed',
                'category' => 'Food',
                'amount' => '12.00',
                'expense_date' => '2026-12-03',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('expenses', [
            'id' => $expense->id,
            'user_id' => $otherUser->id,
            'category' => 'Bills',
            'item_name' => 'Private expense',
        ]);
    }
}
