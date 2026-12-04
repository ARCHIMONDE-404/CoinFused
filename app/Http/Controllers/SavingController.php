<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

        return DB::transaction(function () use ($data) {
            $user = auth()->user();

            $balance = $user->savings()
                ->lockForUpdate()
                ->get()
                ->reduce(function ($carry, $saving) {
                    return $carry + ($saving->type === 'deposit' ? $saving->amount : -$saving->amount);
                }, 0);

            if ($data['type'] === 'withdraw' && $data['amount'] > $balance) {
                throw ValidationException::withMessages([
                    'amount' => 'Insufficient savings balance. You cannot withdraw more than your current savings.',
                ]);
            }

            $user->savings()->create($data);

            return redirect('/savings')->with('success', 'Savings entry added.');
        });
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

        return DB::transaction(function () use ($data, $id) {
            $user = auth()->user();

            $existingSaving = $user->savings()->findOrFail($id);

            $balance = $user->savings()
                ->lockForUpdate()
                ->get()
                ->reduce(function ($carry, $saving) {
                    return $carry + ($saving->type === 'deposit' ? $saving->amount : -$saving->amount);
                }, 0);

            $adjustedBalance = $balance;
            if ($existingSaving->type === 'deposit') {
                $adjustedBalance -= $existingSaving->amount;
            } else {
                $adjustedBalance += $existingSaving->amount;
            }

            if ($data['type'] === 'withdraw' && $data['amount'] > $adjustedBalance) {
                throw ValidationException::withMessages([
                    'amount' => 'Insufficient savings balance. You cannot withdraw more than your current savings.',
                ]);
            }

            $existingSaving->update($data);

            return redirect('/savings')->with('success', 'Savings entry updated.');
        });
    }

    public function destroy($id)
    {
        auth()->user()->savings()->findOrFail($id)->delete();

        return redirect('/savings')->with('success', 'Savings entry deleted.');
    }
}