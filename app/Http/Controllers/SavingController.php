<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SavingController extends Controller
{
    public function index()
    {
        $savings = auth()->user()->savings()->latest('saving_date')->get();

        $deposits    = $savings->where('type', 'deposit')->sum('amount');
        $withdrawals = $savings->where('type', 'withdraw')->sum('amount');
        $balance     = $deposits - $withdrawals;

        return view('savings', compact('savings', 'balance'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'        => 'required|in:deposit,withdraw',
            'amount'      => 'required|numeric|min:0.01|max:99999999.99',
            'saving_date' => 'required|date',
        ]);

        auth()->user()->savings()->create($data);

        return redirect('/savings')->with('success', 'Savings entry added.');
    }

    public function edit($id)
    {
        $saving = auth()->user()->savings()->findOrFail($id);
        return view('savings-edit', compact('saving'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'type'        => 'required|in:deposit,withdraw',
            'amount'      => 'required|numeric|min:0.01|max:99999999.99',
            'saving_date' => 'required|date',
        ]);

        auth()->user()->savings()->findOrFail($id)->update($data);

        return redirect('/savings')->with('success', 'Savings entry updated.');
    }

    public function destroy($id)
    {
        auth()->user()->savings()->findOrFail($id)->delete();

        return redirect('/savings')->with('success', 'Savings entry deleted.');
    }
}