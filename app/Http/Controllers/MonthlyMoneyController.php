<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MonthlyMoneyController extends Controller
{
    public function index()
    {
        $records = auth()->user()->monthlyMoney()->orderByDesc('month')->get();
        return view('monthly-money', compact('records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'month'  => 'required|date_format:Y-m',
            'amount' => 'required|numeric|min:0|max:99999999.99',
        ]);

        auth()->user()->monthlyMoney()->updateOrCreate(
            ['month' => $data['month'] . '-01'],
            ['amount' => $data['amount']]
        );

        return redirect('/monthly-money')->with('success', 'Monthly money saved.');
    }
}