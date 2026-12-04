<?php

namespace App\Http\Controllers;

use App\Support\ReportingPeriod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncomeController extends Controller
{
    public function create()
    {
        return view('incomes');
    }

    public function index(Request $request, ReportingPeriod $periods)
    {
        $validated = $request->validate([
            'period' => ['sometimes', 'string', Rule::in(array_keys($periods->options()))],
            'anchor_date' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ]);
        $anchorDate = $validated['anchor_date'] ?? null;
        $period = $validated['period'] ?? 'monthly';
        $range = $periods->bounds($period, $anchorDate);
        $incomes = $request->user()->incomes()
            ->whereBetween('income_date', [$range['start'], $range['end']])
            ->orderByDesc('income_date')
            ->get();
        $total = $incomes->sum('amount');

        return view('income-list', [
            'incomes' => $incomes,
            'total' => $total,
            'period' => $period,
            'anchorDate' => $anchorDate,
            'periodOptions' => $periods->options(),
            'range' => $range,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'source' => 'required|string|max:150',
            'amount' => 'required|numeric|min:0.01|max:99999999.99',
            'income_date' => 'required|date',
        ]);

        auth()->user()->incomes()->create($data);

        return redirect()->route('incomes.create')->with('success', 'Income added.');
    }

    public function edit($id)
    {
        $income = auth()->user()->incomes()->findOrFail($id);

        return view('incomes-edit', compact('income'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'source' => 'required|string|max:150',
            'amount' => 'required|numeric|min:0.01|max:99999999.99',
            'income_date' => 'required|date',
        ]);

        auth()->user()->incomes()->findOrFail($id)->update($data);

        return redirect()->route('incomes.create')->with('success', 'Income updated.');
    }

    public function destroy($id)
    {
        auth()->user()->incomes()->findOrFail($id)->delete();

        return redirect()->route('incomes.index')->with('success', 'Income deleted.');
    }
}
