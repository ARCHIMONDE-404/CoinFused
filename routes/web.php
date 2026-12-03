<?php

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\MonthlyMoneyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SavingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    $month = $request->query('month', date('Y-m'));
    $start = $month.'-01';
    $end = date('Y-m-t', strtotime($start));

    $monthly = $user->monthlyMoney()->where('month', $start)->value('amount') ?? 0;
    $incomes = $user->incomes()->whereBetween('income_date', [$start, $end])->orderBy('income_date')->get();
    $expenses = $user->expenses()->whereBetween('expense_date', [$start, $end])->orderBy('expense_date')->get();
    $savings = $user->savings()->whereBetween('saving_date', [$start, $end])->get();

    $totalIncome = $incomes->sum('amount');
    $totalExpenses = $expenses->sum('amount');
    $netSavings = $savings->where('type', 'deposit')->sum('amount')
                   - $savings->where('type', 'withdraw')->sum('amount');
    $available = $monthly + $totalIncome;
    $remaining = $available - $totalExpenses - $netSavings;

    return view('dashboard', compact(
        'month', 'monthly', 'incomes', 'expenses',
        'totalIncome', 'totalExpenses', 'netSavings', 'available', 'remaining'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/expenses', [ExpenseController::class, 'index']);
    Route::post('/expenses', [ExpenseController::class, 'store']);
    Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit']);
    Route::put('/expenses/{id}', [ExpenseController::class, 'update']);
    Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy']);

    Route::get('/incomes', [IncomeController::class, 'index']);
    Route::post('/incomes', [IncomeController::class, 'store']);
    Route::get('/incomes/{id}/edit', [IncomeController::class, 'edit']);
    Route::put('/incomes/{id}', [IncomeController::class, 'update']);
    Route::delete('/incomes/{id}', [IncomeController::class, 'destroy']);

    Route::get('/savings', [SavingController::class, 'index']);
    Route::post('/savings', [SavingController::class, 'store']);
    Route::get('/savings/{id}/edit', [SavingController::class, 'edit']);
    Route::put('/savings/{id}', [SavingController::class, 'update']);
    Route::delete('/savings/{id}', [SavingController::class, 'destroy']);

    Route::get('/monthly-money', [MonthlyMoneyController::class, 'index']);
    Route::post('/monthly-money', [MonthlyMoneyController::class, 'store']);
});

require __DIR__.'/auth.php';
