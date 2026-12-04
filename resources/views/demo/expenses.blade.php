<x-guest-layout>
    <div class="max-w-5xl mx-auto space-y-5 w-full sm:max-w-none px-4">
        <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-2xl text-sm font-medium">
            Demo mode: This form is for preview only. Data is not saved.
        </div>

        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Demo Expense pages">
            <a href="{{ route('demo.expenses') }}#add-expense" aria-current="page" class="rounded-full bg-plum-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">Add Expense</a>
            <a href="{{ route('demo.incomes') }}" class="rounded-full border border-plum-200 bg-white px-4 py-2 text-sm font-semibold text-plum-800 hover:bg-plum-50">Add Income (Demo)</a>
            <a href="{{ route('expenses.index') }}" class="rounded-full border border-plum-200 bg-white px-4 py-2 text-sm font-semibold text-plum-800 hover:bg-plum-50">View Expenses (requires login)</a>
        </div>

        <section id="add-expense" class="scroll-mt-20 rounded-3xl border border-plum-200/80 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="mb-4 flex items-center gap-2 text-lg font-extrabold text-plum-900">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-plum-100 font-bold text-plum-600">−</span>
                <span>Add Expense</span>
            </h3>
            <form class="grid grid-cols-1 gap-3 sm:grid-cols-4 sm:gap-4">
                <input type="text" name="item_name" placeholder="Item name (e.g. Food, Bills)" class="rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500 sm:col-span-2" required>
                <select name="category" class="rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500" required>
                    <option value="" disabled selected>Select category</option>
                    @foreach ($categoryOptions as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
                <input type="number" step="0.01" name="amount" placeholder="Amount (₱)" class="rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500" required>
                <input type="date" name="expense_date" value="{{ today(config('app.timezone'))->toDateString() }}" class="rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500" required>
                <button type="button" class="rounded-xl bg-gradient-to-r from-plum-500 to-plum-600 px-5 py-2.5 font-semibold text-white shadow-sm shadow-plum-500/20 transition hover:from-plum-600 hover:to-plum-700 sm:col-span-4">
                    Add Expense (Demo)
                </button>
            </form>
        </section>
    </div>
</x-guest-layout>