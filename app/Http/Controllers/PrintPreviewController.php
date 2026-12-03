<?php

namespace App\Http\Controllers;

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
        ]);
        $category = $validated['category'] ?? 'expenses';
        $period = $validated['period'] ?? 'monthly';
        $range = $periods->bounds($period);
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
        $netSavings = $savings->where('type', 'deposit')->sum('amount')
            - $savings->where('type', 'withdraw')->sum('amount');

        $rangeStartMonth = CarbonImmutable::parse($range['start'], config('app.timezone'))
            ->startOfMonth()
            ->toDateString();
        $rangeEndMonth = CarbonImmutable::parse($range['end'], config('app.timezone'))
            ->startOfMonth()
            ->toDateString();
        $monthlyMoney = $user->monthlyMoney()
            ->whereBetween('month', [$rangeStartMonth, $rangeEndMonth])
            ->sum('amount');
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
            'periodOptions' => $periods->options(),
            'range' => $range,
            'incomes' => $incomes,
            'expenses' => $expenses,
            'summary' => $summary,
            'totalIncome' => $totalIncome,
            'totalExpenses' => $totalExpenses,
        ]);
    }
}
