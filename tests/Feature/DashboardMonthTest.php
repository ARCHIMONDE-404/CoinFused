<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardMonthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-03 12:00:00', config('app.timezone')));
    }

    public function test_dashboard_uses_the_selected_valid_month_for_its_date_range(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->monthlyMoney()->create(['month' => '2026-02-01', 'amount' => 250]);
        $user->incomes()->create(['source' => 'February income', 'amount' => 100, 'income_date' => '2026-02-28']);
        $user->incomes()->create(['source' => 'March income', 'amount' => 200, 'income_date' => '2026-03-01']);
        $user->expenses()->create(['item_name' => 'February expense', 'amount' => 40, 'expense_date' => '2026-02-01']);
        $otherUser->incomes()->create(['source' => 'Another user', 'amount' => 900, 'income_date' => '2026-02-15']);

        $response = $this->actingAs($user)->get('/dashboard?month=2026-02');

        $response->assertOk();
        $this->assertSame('2026-02', $response->viewData('month'));
        $this->assertSame(250, $response->viewData('monthly'));
        $this->assertSame(['February income'], $response->viewData('incomes')->pluck('source')->all());
        $this->assertSame(['February expense'], $response->viewData('expenses')->pluck('item_name')->all());
    }

    public function test_dashboard_keeps_the_shared_print_menu_without_a_direct_print_button(): void
    {
        $response = $this->actingAs(User::factory()->create())->get('/dashboard');

        $response->assertOk()
            ->assertSee('Open print options')
            ->assertSee('Expenses')
            ->assertSee('Income')
            ->assertSee('Money Summary')
            ->assertDontSee('window.print()', false);
    }

    public function test_dashboard_defaults_to_the_current_month_in_the_configured_timezone(): void
    {
        config(['app.timezone' => 'Asia/Manila']);
        $this->travelTo(CarbonImmutable::parse('2026-12-31 16:30:00', 'UTC'));

        $response = $this->actingAs(User::factory()->create())->get('/dashboard');

        $response->assertOk();
        $this->assertSame('2027-01', $response->viewData('month'));
    }

    #[DataProvider('invalidMonths')]
    public function test_dashboard_falls_back_to_the_current_month_for_invalid_month_values(string $invalidMonth): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/dashboard?month='.urlencode($invalidMonth));

        $response->assertOk();
        $this->assertSame(now(config('app.timezone'))->format('Y-m'), $response->viewData('month'));
    }

    public static function invalidMonths(): array
    {
        return [
            'month missing leading zero' => ['2026-1'],
            'month greater than twelve' => ['2026-13'],
            'month zero' => ['2026-00'],
            'month name' => ['December'],
            'year zero' => ['0000-01'],
            'year wider than four digits' => ['10000-01'],
        ];
    }
}
