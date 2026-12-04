@php
    $recentTransactions = collect()
        ->merge($expenses->map(fn ($e) => [
            'type' => 'expense',
            'title' => $e->item_name,
            'amount' => (float) $e->amount,
            'date' => $e->expense_date,
            'id' => $e->id,
        ]))
        ->merge($incomes->map(fn ($i) => [
            'type' => 'income',
            'title' => $i->source,
            'amount' => (float) $i->amount,
            'date' => $i->income_date,
            'id' => $i->id,
        ]))
        ->sortByDesc(fn ($tx) => $tx['date'] . '-' . str_pad((string) $tx['id'], 10, '0', STR_PAD_LEFT))
        ->take(4)
        ->values();

    $spentPct = $monthly > 0 ? min(100, max(0, round(($totalExpenses / $monthly) * 100))) : 0;
    $remainingPct = $monthly > 0 ? min(100, max(0, round(($remaining / $monthly) * 100))) : 0;
    $monthLabel = \Carbon\Carbon::parse($month . '-01')->format('F Y');
@endphp

<x-app-layout>
    <x-slot name="header">
        <form method="GET" action="/dashboard" class="hidden lg:flex items-center gap-2 print:hidden">
            <span class="text-xs font-bold uppercase tracking-wider text-plum-500">Month</span>
            <input type="month"
                   name="month"
                   value="{{ $month }}"
                   class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl text-xs font-semibold text-plum-900 bg-white/90 py-1.5 px-2.5 shadow-sm">
            <button type="submit"
                    class="px-3 py-1.5 rounded-xl bg-gradient-to-r from-plum-500 to-plum-600 text-white text-xs font-semibold shadow-sm hover:from-plum-600 hover:to-plum-700 transition">
                View
            </button>
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-plum-200 bg-white/90 text-plum-800 text-xs font-semibold hover:bg-plum-50 transition shadow-sm">
                <svg class="w-3.5 h-3.5 text-plum-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v6H6v-6z" />
                </svg>
                <span>Print</span>
            </button>
        </form>
    </x-slot>

    <div class="max-w-6xl mx-auto space-y-5 print:space-y-4">

        <!-- Print-only Month Heading -->
        <div class="hidden print:block text-sm font-semibold text-gray-700">
            Monthly Summary &mdash; {{ $monthLabel }}
        </div>

        <!-- Hero Welcome Banner -->
        <section data-cat-banner class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#EFE6FF] via-[#E6D7FE] to-[#DBC5FD] border border-plum-200 px-5 sm:px-8 pt-5 pb-3 sm:py-6 shadow-sm print:hidden">
            <!-- Subtle Sparkles -->
            <svg class="absolute top-3 left-1/2 w-5 h-5 text-white/75 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2L14 10L22 12L14 14L12 22L10 14L2 12L10 10L12 2Z" />
            </svg>
            <svg class="hidden sm:block absolute bottom-4 left-[42%] w-3.5 h-3.5 text-white/60 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2L14 10L22 12L14 14L12 22L10 14L2 12L10 10L12 2Z" />
            </svg>

            <div class="flex items-end sm:items-center justify-between gap-2">
                <div class="z-10 pb-2 sm:pb-0" data-cat-copy>
                    <h1 class="text-xl sm:text-3xl font-extrabold tracking-tight text-plum-900 leading-tight">
                        Welcome back,<br class="sm:hidden"> {{ Auth::user()->name }}!
                    </h1>
                    <p class="mt-1.5 text-xs sm:text-base font-medium text-plum-700 flex items-center gap-1">
                        <span>Your money, minus the mystery.</span>
                        <span class="text-plum-600" aria-hidden="true">&#10084;</span>
                    </p>
                </div>

                <div class="relative z-10 shrink-0">
                    <x-dashboard-cat
                        variant="resting"
                        behavior="banner-playful"
                        class="dashboard-cat-banner w-36 h-28 sm:w-64 sm:h-44"
                    />
                </div>
            </div>
        </section>

        <!-- Top 3 Summary Cards -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            <!-- Your Money -->
            <div class="bg-white rounded-3xl border border-plum-200/80 p-4 sm:p-5 shadow-sm print:rounded-lg print:border-gray-300 print:shadow-none">
                <div class="flex items-center justify-between gap-3 md:block">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-12 md:w-10 md:h-10 rounded-2xl bg-gradient-to-br from-plum-500 to-plum-600 text-white flex items-center justify-center shrink-0 print:hidden">
                            <svg class="w-6 h-6 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h13a2 2 0 012 2v2h-5a2 2 0 000 4h5v4a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm md:text-base font-bold text-plum-900">Your Money</h2>
                            <p class="md:hidden text-2xl font-extrabold tracking-tight text-plum-900">
                                ₱{{ number_format($available, 2) }}
                            </p>
                        </div>
                    </div>

                    <!-- Mobile Burst Lines -->
                    <svg class="w-6 h-6 text-plum-600 md:hidden shrink-0 print:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                        <path d="M5 6L10 10M4 13H10M6 19L10 16" />
                    </svg>
                </div>

                <p class="hidden md:block mt-3 text-3xl font-extrabold tracking-tight text-plum-900">
                    ₱{{ number_format($available, 2) }}
                </p>

                <p class="mt-2 md:mt-1.5 text-xs text-plum-700 leading-relaxed">
                    ₱{{ number_format($monthly, 2) }} Monthly Money + ₱{{ number_format($totalIncome, 2) }} Additional Income
                </p>

                <div class="mt-3 h-2 w-full rounded-full bg-plum-100 overflow-hidden print:hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-plum-400 to-plum-600"
                         style="width: {{ $remainingPct }}%"></div>
                </div>
            </div>

            <!-- Where Your Money Went -->
            <div class="bg-white rounded-3xl border border-plum-200/80 p-4 sm:p-5 shadow-sm flex items-center justify-between gap-3 print:rounded-lg print:border-gray-300 print:shadow-none">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 md:w-10 md:h-10 rounded-2xl bg-gradient-to-br from-plum-500 to-plum-600 text-white flex items-center justify-center shrink-0 print:hidden">
                            <svg class="w-6 h-6 md:w-5 md:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 6h6m-6 4h4" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm md:text-base font-bold text-plum-900">Where Your Money Went</h2>
                            <p class="md:hidden text-2xl font-extrabold tracking-tight text-plum-900">
                                ₱{{ number_format($totalExpenses, 2) }}
                            </p>
                        </div>
                    </div>

                    <p class="hidden md:block mt-3 text-3xl font-extrabold tracking-tight text-plum-900">
                        ₱{{ number_format($totalExpenses, 2) }}
                    </p>

                    <p class="mt-2 md:mt-1.5 text-xs text-plum-700">
                        Total Expenses ({{ $spentPct }}% of available)
                    </p>
                </div>

                <!-- Mini Pie Indicator -->
                <div class="w-14 h-14 rounded-full shrink-0 border-4 border-plum-100 print:hidden"
                     style="background: conic-gradient(#724FD6 0% {{ $spentPct }}%, #D8C4FC {{ $spentPct }}% 100%);"
                     title="{{ $spentPct }}% spent">
                </div>
            </div>

            <!-- Remaining Money -->
            <div class="bg-white rounded-3xl border border-plum-200/80 p-4 sm:p-5 shadow-sm print:rounded-lg print:border-gray-300 print:shadow-none">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-12 md:w-10 md:h-10 rounded-2xl bg-gradient-to-br from-plum-500 to-plum-600 text-white flex items-center justify-center shrink-0 print:hidden">
                            <svg class="w-6 h-6 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l2.9 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 7.1-1.01L12 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm md:text-base font-bold text-plum-900">Remaining Money</h2>
                            <p class="md:hidden text-2xl font-extrabold tracking-tight {{ $remaining < 0 ? 'text-rose-600' : 'text-plum-900' }}">
                                ₱{{ number_format($remaining, 2) }}
                            </p>
                            @if ($remaining < 0)
                                <p class="md:hidden mt-1 text-sm font-semibold text-rose-600">You have exceeded your monthly budget.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Burst Lines -->
                    <svg class="w-6 h-6 text-plum-600 shrink-0 print:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                        <path d="M5 6L10 10M4 13H10M6 19L10 16" />
                    </svg>
                </div>

                <p class="hidden md:block mt-3 text-3xl font-extrabold tracking-tight {{ $remaining < 0 ? 'text-rose-600' : 'text-plum-900' }}">
                    ₱{{ number_format($remaining, 2) }}
                </p>

                @if ($remaining < 0)
                    <p class="mt-2 text-sm font-semibold text-rose-600">You have exceeded your monthly budget.</p>
                @endif

                <div class="mt-2 md:mt-1.5 flex flex-wrap items-center justify-between gap-1 text-xs text-plum-700">
                    <span>Available Balance</span>
                    <span class="px-2 py-0.5 rounded-full bg-plum-100 text-plum-800 font-semibold">
                        Net Savings: ₱{{ number_format($netSavings, 2) }}
                    </span>
                </div>
            </div>
        </section>

        <!-- Mobile Month Filter & Print Bar -->
        <div class="lg:hidden flex flex-wrap items-center justify-between gap-2 bg-white/90 border border-plum-200/80 rounded-2xl px-4 py-3 shadow-sm print:hidden">
            <form method="GET" action="/dashboard" class="flex items-center gap-2 flex-1">
                <input type="month"
                       name="month"
                       value="{{ $month }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl text-xs font-semibold text-plum-900 bg-white flex-1 min-w-0">
                <button type="submit"
                        class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-plum-500 to-plum-600 text-white text-xs font-semibold shadow-sm">
                    View
                </button>
            </form>
            <button type="button"
                    onclick="window.print()"
                    class="px-3 py-2 rounded-xl border border-plum-200 bg-white text-plum-800 text-xs font-semibold">
                Print
            </button>
        </div>

        <!-- Recent Transactions + Mascot Encouragement Row -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 print:hidden">
            <!-- Recent Transactions -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-plum-200/80 p-5 sm:p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-extrabold text-plum-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-plum-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Recent Transactions</span>
                    </h2>
                    <a href="#money-summary"
                       class="text-sm font-semibold text-plum-700 hover:text-plum-900 inline-flex items-center gap-1 transition">
                        <span>View All</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="divide-y divide-plum-100">
                    @forelse ($recentTransactions as $tx)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($tx['type'] === 'income')
                                    <span class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 font-bold text-base">
                                        +
                                    </span>
                                @else
                                    <span class="w-9 h-9 rounded-full bg-plum-100 text-plum-600 flex items-center justify-center shrink-0 font-bold text-base">
                                        &minus;
                                    </span>
                                @endif

                                <div class="min-w-0">
                                    <p class="font-semibold text-plum-900 truncate">{{ $tx['title'] }}</p>
                                    <p class="text-xs text-plum-500 sm:hidden">
                                        {{ \Carbon\Carbon::parse($tx['date'])->format('M j, Y') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-6 shrink-0">
                                <span class="font-bold text-sm sm:text-base {{ $tx['type'] === 'income' ? 'text-emerald-600' : 'text-rose-500' }}">
                                    {{ $tx['type'] === 'income' ? '+' : '-' }}₱{{ number_format($tx['amount'], 2) }}
                                </span>
                                <span class="hidden sm:inline text-xs font-medium text-plum-500 w-24 text-right">
                                    {{ \Carbon\Carbon::parse($tx['date'])->format('M j, Y') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <p class="text-sm text-plum-600">No income or expenses recorded for {{ $monthLabel }} yet.</p>
                            <div class="mt-3 flex justify-center gap-3">
                                <a href="/expenses#add-expense"
                                   class="px-3.5 py-1.5 rounded-xl bg-plum-100 text-plum-800 text-xs font-semibold hover:bg-plum-200 transition">
                                    + Add Expense
                                </a>
                                <a href="/incomes#add-income"
                                   class="px-3.5 py-1.5 rounded-xl bg-plum-100 text-plum-800 text-xs font-semibold hover:bg-plum-200 transition">
                                    + Add Income
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Encouragement Card -->
            <div class="lg:col-span-5 relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#F3EBFF] via-[#EAE0FE] to-[#DFCCFC] border border-plum-200 p-5 sm:p-6 shadow-sm flex items-center justify-between gap-4">
                <x-dashboard-cat
                    variant="coin"
                    :initial-mood="$spentPct > 80 ? 'overspent' : ($remainingPct >= 35 ? 'saved' : 'happy')"
                    sleep-after="15000"
                    class="dashboard-cat-encouragement w-28 h-28 sm:w-36 sm:h-36 shrink-0"
                />
                <div class="min-w-0">
                    <h3 class="text-xl sm:text-2xl font-extrabold text-plum-900 leading-tight">
                        You&rsquo;re doing great!
                    </h3>
                    <p class="mt-1.5 text-sm font-medium text-plum-700">
                        Keep tracking your money!
                    </p>
                    <svg class="mt-3 w-28 h-3 text-plum-600" viewBox="0 0 120 12" fill="none" aria-hidden="true">
                        <path d="M2 8C35 2 85 2 118 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                    </svg>
                </div>
            </div>
        </section>

        <!-- Detailed My Money Summary Breakdown -->
        <section id="money-summary" class="grid grid-cols-1 md:grid-cols-2 gap-5 scroll-mt-20">
            <div class="bg-white rounded-3xl border border-plum-200/80 p-6 shadow-sm print:rounded-lg print:border-gray-300 print:shadow-none">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-extrabold text-plum-900">Your Money Breakdown</h3>
                    <a href="/incomes" class="text-xs font-semibold text-plum-600 hover:underline print:hidden">Manage Income</a>
                </div>
                <div class="flex justify-between border-b border-plum-100 py-2.5 text-sm">
                    <span class="text-plum-800 font-medium">Monthly money</span>
                    <span class="font-semibold text-plum-900">₱{{ number_format($monthly, 2) }}</span>
                </div>
                @foreach ($incomes as $income)
                    <div class="flex justify-between border-b border-plum-100 py-2.5 text-sm">
                        <span class="text-plum-800">
                            {{ $income->source }}
                            <span class="text-plum-400 text-xs">({{ $income->income_date }})</span>
                        </span>
                        <span class="font-semibold text-emerald-600">+₱{{ number_format($income->amount, 2) }}</span>
                    </div>
                @endforeach
                <div class="flex justify-between pt-3 font-bold text-plum-900">
                    <span>Total Available</span>
                    <span>₱{{ number_format($available, 2) }}</span>
                </div>
                <div class="flex justify-between border-t border-plum-100 pt-3 font-bold text-plum-900">
                    <span>Total Expenses</span>
                    <span class="text-rose-600">-₱{{ number_format($totalExpenses, 2) }}</span>
                </div>
                <div class="flex justify-between pt-3 font-bold {{ $remaining < 0 ? 'text-rose-600' : 'text-plum-900' }}">
                    <span>Remaining Money</span>
                    <span>{{ $remaining < 0 ? '-' : '' }}₱{{ number_format(abs($remaining), 2) }}</span>
                </div>
                @if ($remaining < 0)
                    <p class="mt-2 text-sm font-semibold text-rose-600">You have exceeded your monthly budget.</p>
                @endif
            </div>

            <div class="bg-white rounded-3xl border border-plum-200/80 p-6 shadow-sm print:rounded-lg print:border-gray-300 print:shadow-none">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-extrabold text-plum-900">Where Your Money Went</h3>
                    <a href="/expenses" class="text-xs font-semibold text-plum-600 hover:underline print:hidden">Manage Expenses</a>
                </div>
                @forelse ($expenses as $expense)
                    <div class="flex justify-between border-b border-plum-100 py-2.5 text-sm">
                        <span class="text-plum-800">
                            {{ $expense->item_name }}
                            <span class="text-plum-400 text-xs">({{ $expense->category ?? 'Uncategorized' }} · {{ $expense->expense_date }})</span>
                        </span>
                        <span class="font-semibold text-rose-600">-₱{{ number_format($expense->amount, 2) }}</span>
                    </div>
                @empty
                    <p class="text-plum-500 text-sm py-3">No expenses this month.</p>
                @endforelse
                @if ($expenseCategoryTotals)
                    <div class="mt-3 border-t border-plum-100 pt-3">
                        <h4 class="mb-2 text-xs font-bold uppercase tracking-wide text-plum-500">Expenses by category</h4>
                        @foreach ($expenseCategoryTotals as $category => $categoryTotal)
                            <div class="flex justify-between py-1 text-xs text-plum-700">
                                <span>{{ $category }}</span>
                                <span class="font-semibold">&#8369;{{ number_format($categoryTotal, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="flex justify-between pt-3 font-bold text-plum-900">
                    <span>Total Expenses</span>
                    <span>₱{{ number_format($totalExpenses, 2) }}</span>
                </div>
            </div>
        </section>

    </div>
</x-app-layout>
