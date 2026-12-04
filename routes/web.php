<?php

use App\Http\Controllers\CoinfusedGuideController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\MonthlyMoneyController;
use App\Http\Controllers\PrintPreviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SavingController;
use App\Support\ExpenseCategories;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/demo/expenses', function () {
    return view('demo.expenses', [
        'categoryOptions' => ExpenseCategories::OPTIONS,
    ]);
})->name('demo.expenses');

Route::get('/demo/incomes', function () {
    return view('demo.incomes');
})->name('demo.incomes');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    $timezone = config('app.timezone');
    $requestedMonth = $request->query('month');
    $isValidMonth = is_string($requestedMonth)
        && preg_match('/\A(?!0000)[0-9]{4}-(0[1-9]|1[0-2])\z/', $requestedMonth) === 1;
    $month = $isValidMonth
        ? $requestedMonth
        : now($timezone)->format('Y-m');
    $monthStart = CarbonImmutable::createFromFormat('!Y-m-d', $month.'-01', $timezone);
    $start = $monthStart->toDateString();
    $end = $monthStart->endOfMonth()->toDateString();

    $monthly = $user->monthlyMoney()->where('month', $start)->value('amount') ?? 0;
    $incomes = $user->incomes()->whereBetween('income_date', [$start, $end])->orderBy('income_date')->get();
    $expenses = $user->expenses()->whereBetween('expense_date', [$start, $end])->orderBy('expense_date')->get();
    $savings = $user->savings()->whereBetween('saving_date', [$start, $end])->get();

    $totalIncome = $incomes->sum('amount');
    $totalExpenses = $expenses->sum('amount');
    $expenseCategoryTotals = ExpenseCategories::totals($expenses);
    $netSavings = $savings->where('type', 'deposit')->sum('amount')
                   - $savings->where('type', 'withdraw')->sum('amount');
    $available = $monthly + $totalIncome;
    $remaining = $monthly - $totalExpenses;

    return view('dashboard', compact(
        'month', 'monthly', 'incomes', 'expenses',
        'totalIncome', 'totalExpenses', 'expenseCategoryTotals', 'netSavings', 'available', 'remaining'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::view('/settings', 'settings')->name('settings');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/guide/ask', CoinfusedGuideController::class)
        ->middleware('throttle:20,1')
        ->name('guide.ask');

    Route::get('/print-preview', PrintPreviewController::class)->name('print.preview');

    Route::get('/expenses', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::get('/expenses/list', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/expenses/{id}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    Route::get('/incomes', [IncomeController::class, 'create'])->name('incomes.create');
    Route::get('/incomes/list', [IncomeController::class, 'index'])->name('incomes.index');
    Route::post('/incomes', [IncomeController::class, 'store'])->name('incomes.store');
    Route::get('/incomes/{id}/edit', [IncomeController::class, 'edit'])->name('incomes.edit');
    Route::put('/incomes/{id}', [IncomeController::class, 'update'])->name('incomes.update');
    Route::delete('/incomes/{id}', [IncomeController::class, 'destroy'])->name('incomes.destroy');

    Route::get('/savings', [SavingController::class, 'index']);
    Route::post('/savings', [SavingController::class, 'store']);
    Route::get('/savings/{id}/edit', [SavingController::class, 'edit']);
    Route::put('/savings/{id}', [SavingController::class, 'update']);
    Route::delete('/savings/{id}', [SavingController::class, 'destroy']);

    Route::get('/monthly-money', [MonthlyMoneyController::class, 'index']);
    Route::post('/monthly-money', [MonthlyMoneyController::class, 'store']);
});

require __DIR__.'/auth.php';
