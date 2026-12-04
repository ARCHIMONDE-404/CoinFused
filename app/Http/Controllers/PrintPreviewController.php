<?php

namespace App\Http\Controllers;

use App\Support\ExpenseCategories;
use App\Support\ReportingPeriod;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrintPreviewController extends Controller
{
    public function __invoke(Request $request, ReportingPeriod $periods)
    {
        $categoryOptions = [
            'expenses' => 'Expenses',
            'income' => 'Income',
            'summary' => 'Money Summary',
        ];

        $validated = $request->validate([
            'category' => ['sometimes', 'string', Rule::in(array_keys($categoryOptions))],
            'period' => ['sometimes', 'string', Rule::in(array_keys($periods->options()))],
            'anchor_date' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ]);
        $category = $validated['category'] ?? 'expenses';
        $period = $validated['period'] ?? 'monthly';
        $anchorDate = $validated['anchor_date'] ?? null;
        $range = $periods->bounds($period, $anchorDate);
        $user = $request->user();

        $incomes = $user->incomes()
            ->whereBetween('income_date', [$range['start'], $range['end']])
            ->orderByDesc('income_date')
            ->get();
        $expenses = $user->expenses()
            ->whereBetween('expense_date', [$range['start'], $range['end']])
            ->orderByDesc('expense_date')
            ->get();
        $savings = $user->savings()
            ->whereBetween('saving_date', [$range['start'], $range['end']])
            ->get();

        $totalIncome = $incomes->sum('amount');
        $totalExpenses = $expenses->sum('amount');
        $expenseCategoryTotals = ExpenseCategories::totals($expenses);
        $netSavings = $savings->where('type', 'deposit')->sum('amount')
            - $savings->where('type', 'withdraw')->sum('amount');

        $rangeStartMonth = CarbonImmutable::parse($range['start'], config('app.timezone'))
            ->startOfMonth()
            ->toDateString();
        $rangeEndMonth = CarbonImmutable::parse($range['end'], config('app.timezone'))
            ->startOfMonth()
            ->toDateString();
        $monthlyMoneyRecords = $user->monthlyMoney()
            ->whereBetween('month', [$rangeStartMonth, $rangeEndMonth])
            ->get();
        $monthlyMoney = $monthlyMoneyRecords->sum(function ($record) use ($period, $range) {
            if ($period === 'monthly') {
                return (float) $record->amount;
            }

            $monthStart = CarbonImmutable::parse($record->month, config('app.timezone'))->startOfMonth()->startOfDay();
            $monthEnd = $monthStart->endOfMonth()->startOfDay();
            $overlapStart = max($monthStart, CarbonImmutable::parse($range['start'], config('app.timezone'))->startOfDay());
            $overlapEnd = min($monthEnd, CarbonImmutable::parse($range['end'], config('app.timezone'))->startOfDay());
            $overlapDays = $overlapStart->diffInDays($overlapEnd) + 1;

            return (float) $record->amount * $overlapDays / $monthStart->daysInMonth;
        });
        $available = $monthlyMoney + $totalIncome;
        $remaining = $available - $totalExpenses - $netSavings;

        $summary = [
            'monthlyMoney' => $monthlyMoney,
            'totalIncome' => $totalIncome,
            'totalExpenses' => $totalExpenses,
            'netSavings' => $netSavings,
            'available' => $available,
            'remaining' => $remaining,
        ];

        return view('print-preview', [
            'category' => $category,
            'categoryOptions' => $categoryOptions,
            'period' => $period,
            'anchorDate' => $anchorDate,
            'periodOptions' => $periods->options(),
            'range' => $range,
            'incomes' => $incomes,
            'expenses' => $expenses,
            'expenseCategoryTotals' => $expenseCategoryTotals,
            'summary' => $summary,
            'monthlyMoneyLabel' => $period === 'monthly' ? 'Monthly money set' : 'Prorated monthly money',
            'monthlyMoneyExplanation' => $period === 'monthly'
                ? null
                : 'Calculated from each month’s budget based on the number of days in that month covered by this report period.',
            'totalIncome' => $totalIncome,
            'totalExpenses' => $totalExpenses,
        ]);
    }
}
