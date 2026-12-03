<?php

namespace App\Http\Controllers;

use App\Support\ReportingPeriod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function create()
    {
        return view('expenses');
    }

    public function index(Request $request, ReportingPeriod $periods)
    {
        $period = $request->validate([
            'period' => ['sometimes', 'string', Rule::in(array_keys($periods->options()))],
        ])['period'] ?? 'monthly';
        $range = $periods->bounds($period);
        $expenses = $request->user()->expenses()
            ->whereBetween('expense_date', [$range['start'], $range['end']])
            ->orderByDesc('expense_date')
            ->get();
        $total = $expenses->sum('amount');

        return view('expense-list', [
            'expenses' => $expenses,
            'total' => $total,
            'period' => $period,
            'periodOptions' => $periods->options(),
            'range' => $range,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_name'    => 'required|string|max:150',
            'amount'       => 'required|numeric|min:0.01|max:99999999.99',
            'expense_date' => 'required|date',
        ]);

        auth()->user()->expenses()->create($data);

        return redirect()->route('expenses.create')->with('success', 'Expense added.');
    }

    public function edit($id)
    {
        $expense = auth()->user()->expenses()->findOrFail($id);
        return view('expenses-edit', compact('expense'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'item_name'    => 'required|string|max:150',
            'amount'       => 'required|numeric|min:0.01|max:99999999.99',
            'expense_date' => 'required|date',
        ]);

        auth()->user()->expenses()->findOrFail($id)->update($data);

        return redirect()->route('expenses.create')->with('success', 'Expense updated.');
    }

    public function destroy($id)
    {
        auth()->user()->expenses()->findOrFail($id)->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted.');
    }
}
