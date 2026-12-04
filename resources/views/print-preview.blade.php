<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-plum-900 leading-tight">Print Preview</h2>
    </x-slot>

    @php($title = $categoryOptions[$category])

    <div class="mx-auto max-w-5xl space-y-5">
        <section class="rounded-3xl border border-plum-200/80 bg-white p-5 shadow-sm sm:p-6 print:hidden">
            <h3 class="mb-4 text-lg font-extrabold text-plum-900">Choose what to print</h3>
            <form method="GET" action="{{ route('print.preview') }}" class="grid grid-cols-1 items-end gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
                <label class="block text-sm font-semibold text-plum-700">
                    Category
                    <select name="category" class="mt-1 block w-full rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500">
                        @foreach ($categoryOptions as $value => $label)
                            <option value="{{ $value }}" @selected($category === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-semibold text-plum-700">
                    Period
                    <select name="period" class="mt-1 block w-full rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500">
                        @foreach ($periodOptions as $value => $label)
                            <option value="{{ $value }}" @selected($period === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-semibold text-plum-700">
                    Date in period
                    <input type="date" name="anchor_date" value="{{ $anchorDate }}" class="mt-1 block w-full rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500">
                </label>
                <button class="rounded-xl bg-plum-100 px-4 py-2.5 text-sm font-semibold text-plum-800 transition hover:bg-plum-200">Update Preview</button>
            </form>
        </section>

        <section class="rounded-3xl border border-plum-200/80 bg-white p-5 shadow-sm sm:p-6 print:rounded-none print:border-0 print:p-0 print:shadow-none">
            <div class="mb-5 border-b border-plum-100 pb-4 print:border-gray-300">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-plum-500">{{ $periodOptions[$period] }}</p>
                <h1 class="mt-1 text-2xl font-extrabold text-plum-950">{{ $title }}</h1>
                <p class="mt-1 text-sm text-plum-600">{{ \Carbon\CarbonImmutable::parse($range['start'])->format('M j, Y') }} – {{ \Carbon\CarbonImmutable::parse($range['end'])->format('M j, Y') }}</p>
            </div>

            @if ($category === 'income')
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead><tr class="border-b border-plum-100 text-xs uppercase tracking-wider text-plum-500"><th class="py-3 pr-4">Source</th><th class="py-3 pr-4">Date</th><th class="py-3 text-right">Amount</th></tr></thead>
                        <tbody class="divide-y divide-plum-100 text-sm">
                            @forelse ($incomes as $income)
                                <tr><td class="py-3 pr-4 font-semibold text-plum-900">{{ $income->source }}</td><td class="py-3 pr-4 text-plum-600">{{ \Carbon\CarbonImmutable::parse($income->income_date)->format('M j, Y') }}</td><td class="py-3 text-right font-bold text-emerald-700">+&#8369;{{ number_format($income->amount, 2) }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="py-8 text-center text-plum-500">No income in this period.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot><tr class="border-t-2 border-plum-200 text-base font-extrabold text-plum-900"><td colspan="2" class="py-4">Total Income</td><td class="py-4 text-right text-emerald-700">+&#8369;{{ number_format($totalIncome, 2) }}</td></tr></tfoot>
                    </table>
                </div>
            @elseif ($category === 'expenses')
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead><tr class="border-b border-plum-100 text-xs uppercase tracking-wider text-plum-500"><th class="py-3 pr-4">Item</th><th class="py-3 pr-4">Category</th><th class="py-3 pr-4">Date</th><th class="py-3 text-right">Amount</th></tr></thead>
                        <tbody class="divide-y divide-plum-100 text-sm">
                            @forelse ($expenses as $expense)
                                <tr><td class="py-3 pr-4 font-semibold text-plum-900">{{ $expense->item_name }}</td><td class="py-3 pr-4 text-plum-600">{{ $expense->category ?? 'Uncategorized' }}</td><td class="py-3 pr-4 text-plum-600">{{ \Carbon\CarbonImmutable::parse($expense->expense_date)->format('M j, Y') }}</td><td class="py-3 text-right font-bold text-rose-600">&#8369;{{ number_format($expense->amount, 2) }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-plum-500">No expenses in this period.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot><tr class="border-t-2 border-plum-200 text-base font-extrabold text-plum-900"><td colspan="3" class="py-4">Total Expenses</td><td class="py-4 text-right text-rose-600">&#8369;{{ number_format($totalExpenses, 2) }}</td></tr></tfoot>
                    </table>
                </div>
            @else
                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl bg-plum-50 p-4"><dt class="text-sm font-medium text-plum-600">{{ $monthlyMoneyLabel }}</dt><dd class="mt-1 text-xl font-extrabold text-plum-900">&#8369;{{ number_format($summary['monthlyMoney'], 2) }}</dd>@if ($monthlyMoneyExplanation)<p class="mt-1 text-xs text-plum-500">{{ $monthlyMoneyExplanation }}</p>@endif</div>
                    <div class="rounded-2xl bg-emerald-50 p-4"><dt class="text-sm font-medium text-emerald-700">Total income</dt><dd class="mt-1 text-xl font-extrabold text-emerald-800">+&#8369;{{ number_format($summary['totalIncome'], 2) }}</dd></div>
                    <div class="rounded-2xl bg-rose-50 p-4"><dt class="text-sm font-medium text-rose-700">Total expenses</dt><dd class="mt-1 text-xl font-extrabold text-rose-700">&#8369;{{ number_format($summary['totalExpenses'], 2) }}</dd></div>
                    <div class="rounded-2xl bg-amber-50 p-4"><dt class="text-sm font-medium text-amber-700">Net savings</dt><dd class="mt-1 text-xl font-extrabold text-amber-800">&#8369;{{ number_format($summary['netSavings'], 2) }}</dd></div>
                    <div class="rounded-2xl border border-plum-200 p-4"><dt class="text-sm font-medium text-plum-600">Available (monthly money + income)</dt><dd class="mt-1 text-xl font-extrabold text-plum-900">&#8369;{{ number_format($summary['available'], 2) }}</dd></div>
                    <div class="rounded-2xl border border-plum-300 bg-white p-4"><dt class="text-sm font-medium text-plum-600">Remaining after expenses and savings</dt><dd class="mt-1 text-xl font-extrabold text-plum-900">&#8369;{{ number_format($summary['remaining'], 2) }}</dd></div>
                </dl>
                @if ($expenseCategoryTotals)
                    <div class="mt-4 rounded-2xl border border-plum-100 p-4">
                        <h2 class="mb-2 text-sm font-bold text-plum-800">Expenses by category</h2>
                        <dl class="grid grid-cols-2 gap-2 text-sm sm:grid-cols-3">
                            @foreach ($expenseCategoryTotals as $category => $categoryTotal)
                                <div class="flex justify-between gap-2 text-plum-700"><dt>{{ $category }}</dt><dd class="font-semibold">&#8369;{{ number_format($categoryTotal, 2) }}</dd></div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            @endif
        </section>

        <div class="flex justify-center print:hidden">
            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-plum-500 to-plum-600 px-6 py-3 font-semibold text-white shadow-sm shadow-plum-500/20 transition hover:from-plum-600 hover:to-plum-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v6H6z" /></svg>
                Print
            </button>
        </div>
    </div>
</x-app-layout>
