<?php

namespace Tests\Feature;

use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class FinancialNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_expense_navigation_is_active_on_add_list_and_edit_pages_only_as_expected(): void
    {
        $user = User::factory()->create();
        $expense = $user->expenses()->create([
            'item_name' => 'Test expense',
            'category' => 'Food',
            'amount' => '10.00',
            'expense_date' => '2026-12-03',
        ]);

        $this->assertNavigationState($this->actingAs($user)->get(route('expenses.create')), 'Add Expense');
        $this->assertNavigationState($this->actingAs($user)->get(route('expenses.index')), 'View Expenses');
        $this->assertNavigationState($this->actingAs($user)->get(route('expenses.edit', $expense->id)), 'View Expenses');
    }

    public function test_income_navigation_is_active_on_add_list_and_edit_pages_only_as_expected(): void
    {
        $user = User::factory()->create();
        $income = $user->incomes()->create([
            'source' => 'Test income',
            'amount' => '20.00',
            'income_date' => '2026-12-03',
        ]);

        $this->assertNavigationState($this->actingAs($user)->get(route('incomes.create')), 'Add Income');
        $this->assertNavigationState($this->actingAs($user)->get(route('incomes.index')), 'View Income');
        $this->assertNavigationState($this->actingAs($user)->get(route('incomes.edit', $income->id)), 'View Income');
    }

    private function assertNavigationState(TestResponse $response, string $activeLabel): void
    {
        $response->assertOk();

        $document = new DOMDocument;
        $previousSetting = libxml_use_internal_errors(true);
        $document->loadHTML($response->getContent());
        libxml_clear_errors();
        libxml_use_internal_errors($previousSetting);

        $xpath = new DOMXPath($document);
        $globalActiveLabels = [];
        foreach ($xpath->query('//nav//a[@aria-current="page"]') as $link) {
            $globalActiveLabels[] = trim($link->textContent);
        }

        $pageTabActiveLabels = [];
        foreach ($xpath->query('//*[@role="tablist"]//a[@aria-current="page"]') as $link) {
            $pageTabActiveLabels[] = trim($link->textContent);
        }

        $this->assertSame([$activeLabel, $activeLabel], $globalActiveLabels);
        $this->assertSame([$activeLabel], $pageTabActiveLabels);
    }
}
