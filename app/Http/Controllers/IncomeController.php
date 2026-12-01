<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index()
    {
        $incomes = auth()->user()->incomes()->latest('income_date')->get();
        return view('incomes', compact('incomes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'source'      => 'required|string|max:150',
            'amount'      => 'required|numeric|min:0.01|max:99999999.99',
            'income_date' => 'required|date',
        ]);

        auth()->user()->incomes()->create($data);

        return redirect('/incomes')->with('success', 'Income added.');
    }

    public function edit($id)
    {
        $income = auth()->user()->incomes()->findOrFail($id);
        return view('incomes-edit', compact('income'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'source'      => 'required|string|max:150',
            'amount'      => 'required|numeric|min:0.01|max:99999999.99',
            'income_date' => 'required|date',
        ]);

        auth()->user()->incomes()->findOrFail($id)->update($data);

        return redirect('/incomes')->with('success', 'Income updated.');
    }

    public function destroy($id)
    {
        auth()->user()->incomes()->findOrFail($id)->delete();

        return redirect('/incomes')->with('success', 'Income deleted.');
    }
}