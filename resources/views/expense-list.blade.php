<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-plum-900 leading-tight">Expenses</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-5">
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium print:hidden">{{ session('success') }}</div>
        @endif

        <div class="flex flex-wrap gap-2 print:hidden" role="tablist" aria-label="Expense pages">
            <a href="{{ route('expenses.create') }}#add-expense" class="rounded-full border border-plum-200 bg-white px-4 py-2 text-sm font-semibold text-plum-800 hover:bg-plum-50">Add Expense</a>
                    <a href="{{ route('expenses.index', ['period' => $period, 'anchor_date' => $anchorDate]) }}" aria-current="page" class="rounded-full bg-plum-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">View Expenses</a>
        </div>

        <section class="rounded-3xl border border-plum-200/80 bg-white p-5 shadow-sm sm:p-6 print:rounded-lg print:border-gray-300 print:shadow-none">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-extrabold text-plum-900">Expense List</h3>
                    <p class="mt-1 text-sm text-plum-600">{{ \Carbon\CarbonImmutable::parse($range['start'])->format('M j, Y') }} – {{ \Carbon\CarbonImmutable::parse($range['end'])->format('M j, Y') }}</p>
                </div>
                <form method="GET" action="{{ route('expenses.index') }}" class="flex flex-wrap items-end gap-2 print:hidden">
                    <label for="expense-period" class="text-sm font-semibold text-plum-700">Period</label>
                    <select id="expense-period" name="period" class="rounded-xl border-plum-200 py-2 text-sm text-plum-900 focus:border-plum-500 focus:ring-plum-500">
                        @foreach ($periodOptions as $value => $label)
                            <option value="{{ $value }}" @selected($period === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <label for="expense-anchor-date" class="text-sm font-semibold text-plum-700">Date in period</label>
                    <input id="expense-anchor-date" type="date" name="anchor_date" value="{{ $anchorDate }}" class="rounded-xl border-plum-200 py-2 text-sm text-plum-900 focus:border-plum-500 focus:ring-plum-500">
                    <button class="rounded-xl bg-plum-100 px-3 py-2 text-sm font-semibold text-plum-800 hover:bg-plum-200">Update</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead><tr class="border-b border-plum-100 text-xs uppercase tracking-wider text-plum-500"><th class="py-3 pr-4">Item</th><th class="py-3 pr-4">Category</th><th class="py-3 pr-4">Amount</th><th class="py-3 pr-4">Date</th><th class="py-3 text-right print:hidden">Actions</th></tr></thead>
                    <tbody class="divide-y divide-plum-100 text-sm">
                        @forelse ($expenses as $expense)
                            <tr class="hover:bg-plum-50/50">
                                <td class="py-3 pr-4 font-semibold text-plum-900">{{ $expense->item_name }}</td>
                                <td class="py-3 pr-4 text-plum-600">{{ $expense->category ?? 'Uncategorized' }}</td>
                                <td class="py-3 pr-4 font-bold text-rose-500">&#8369;{{ number_format($expense->amount, 2) }}</td>
                                <td class="py-3 pr-4 whitespace-nowrap text-plum-600">{{ \Carbon\CarbonImmutable::parse($expense->expense_date)->format('M j, Y') }}</td>
                                <td class="py-3 text-right print:hidden"><div class="inline-flex items-center gap-3"><a href="{{ route('expenses.edit', $expense->id) }}" class="font-semibold text-plum-600 hover:underline">Edit</a><form method="POST" action="{{ route('expenses.destroy', $expense->id) }}" onsubmit="return confirm('Delete this expense?')">@csrf @method('DELETE')<button class="font-semibold text-rose-500 hover:underline">Delete</button></form></div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-plum-500">No expenses in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categoryTotals)
                <div class="mt-5 rounded-2xl border border-plum-100 p-4">
                    <h4 class="mb-2 text-sm font-bold text-plum-800">Expenses by category</h4>
                    <dl class="grid grid-cols-2 gap-2 text-sm sm:grid-cols-3">
                        @foreach ($categoryTotals as $category => $categoryTotal)
                            <div class="flex justify-between gap-2 text-plum-700"><dt>{{ $category }}</dt><dd class="font-semibold">&#8369;{{ number_format($categoryTotal, 2) }}</dd></div>
                        @endforeach
                    </dl>
                </div>
            @endif

            <div class="mt-5 flex items-center justify-between border-t border-plum-100 pt-4 text-base font-extrabold text-plum-900">
                <span>Total Expenses</span><span class="text-rose-600">&#8369;{{ number_format($total, 2) }}</span>
            </div>
        </section>
    </div>
</x-app-layout>
