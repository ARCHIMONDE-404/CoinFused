<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = auth()->user()->expenses()->latest('expense_date')->get();
        return view('expenses', compact('expenses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_name'    => 'required|string|max:150',
            'amount'       => 'required|numeric|min:0.01|max:99999999.99',
            'expense_date' => 'required|date',
        ]);

        auth()->user()->expenses()->create($data);

        return redirect('/expenses')->with('success', 'Expense added.');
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

        return redirect('/expenses')->with('success', 'Expense updated.');
    }

    public function destroy($id)
    {
        auth()->user()->expenses()->findOrFail($id)->delete();

        return redirect('/expenses')->with('success', 'Expense deleted.');
    }
}