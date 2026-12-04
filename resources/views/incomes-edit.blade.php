<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-plum-900 leading-tight">
            Edit Income
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-5">

        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Income pages">
            <a href="{{ route('incomes.create') }}#add-income" class="rounded-full border border-plum-200 bg-white px-4 py-2 text-sm font-semibold text-plum-800 hover:bg-plum-50">Add Income</a>
            <a href="{{ route('incomes.index') }}" aria-current="page" class="rounded-full bg-plum-600 px-4 py-2 text-sm font-semibold text-white shadow-sm">View Income</a>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-plum-200/80 shadow-sm p-5 sm:p-6">
            <form method="POST" action="/incomes/{{ $income->id }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                @csrf
                @method('PUT')
                <input type="text"
                       name="source"
                       placeholder="Source"
                       value="{{ old('source', $income->source) }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm sm:col-span-2 text-plum-900"
                       required>
                <input type="number"
                       step="0.01"
                       name="amount"
                       placeholder="Amount"
                       value="{{ old('amount', $income->amount) }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm text-plum-900"
                       required>
                <input type="date"
                       name="income_date"
                       value="{{ old('income_date', \Carbon\Carbon::parse($income->income_date)->format('Y-m-d')) }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm text-plum-900"
                       required>
                <div class="sm:col-span-4 flex flex-wrap gap-3 pt-1">
                    <button type="submit"
                            class="bg-gradient-to-r from-plum-500 to-plum-600 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm hover:from-plum-600 hover:to-plum-700 transition">
                        Save Changes
                    </button>
                    <a href="/incomes"
                       class="bg-plum-50 border border-plum-200 text-plum-800 font-semibold px-5 py-2.5 rounded-xl hover:bg-plum-100 transition">Cancel</a>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
