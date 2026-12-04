<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-plum-900 leading-tight">Add Expense</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-5">
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Expense pages">
            <a href="{{ route('expenses.create') }}#add-expense" aria-current="page" class="rounded-full bg-plum-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">Add Expense</a>
            <a href="{{ route('expenses.index') }}" class="rounded-full border border-plum-200 bg-white px-4 py-2 text-sm font-semibold text-plum-800 hover:bg-plum-50">View Expenses</a>
        </div>

        <section id="add-expense" class="scroll-mt-20 rounded-3xl border border-plum-200/80 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="mb-4 flex items-center gap-2 text-lg font-extrabold text-plum-900">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-plum-100 font-bold text-plum-600">−</span>
                <span>Add Expense</span>
            </h3>
            <form method="POST" action="{{ route('expenses.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-4 sm:gap-4">
                @csrf
                <input type="text" name="item_name" placeholder="Item name (e.g. Food, Bills)" value="{{ old('item_name') }}" class="rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500 sm:col-span-2" required>
                <select name="category" class="rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500" required>
                    <option value="" disabled @selected(old('category') === null)>Select category</option>
                    @foreach ($categoryOptions as $category)
                        <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <input type="number" step="0.01" name="amount" placeholder="Amount (₱)" value="{{ old('amount') }}" class="rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500" required>
                <input type="date" name="expense_date" value="{{ old('expense_date', today(config('app.timezone'))->toDateString()) }}" class="rounded-xl border-plum-200 text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500" required>
                <button type="submit" class="rounded-xl bg-gradient-to-r from-plum-500 to-plum-600 px-5 py-2.5 font-semibold text-white shadow-sm shadow-plum-500/20 transition hover:from-plum-600 hover:to-plum-700 sm:col-span-4">
                    Add Expense
                </button>
            </form>
        </section>
    </div>
</x-app-layout>
