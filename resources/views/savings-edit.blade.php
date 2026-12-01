<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-plum-900 leading-tight">
            Edit Savings Entry
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-5">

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
            <form method="POST" action="/savings/{{ $saving->id }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                @csrf
                @method('PUT')
                <select name="type"
                        class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm sm:col-span-2 text-plum-900"
                        required>
                    <option value="deposit" @selected(old('type', $saving->type) === 'deposit')>Deposit</option>
                    <option value="withdraw" @selected(old('type', $saving->type) === 'withdraw')>Withdraw</option>
                </select>
                <input type="number"
                       step="0.01"
                       name="amount"
                       placeholder="Amount"
                       value="{{ old('amount', $saving->amount) }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm text-plum-900"
                       required>
                <input type="date"
                       name="saving_date"
                       value="{{ old('saving_date', \Carbon\Carbon::parse($saving->saving_date)->format('Y-m-d')) }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm text-plum-900"
                       required>
                <div class="sm:col-span-4 flex flex-wrap gap-3 pt-1">
                    <button type="submit"
                            class="bg-gradient-to-r from-plum-500 to-plum-600 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm hover:from-plum-600 hover:to-plum-700 transition">
                        Save Changes
                    </button>
                    <a href="/savings"
                       class="bg-plum-50 border border-plum-200 text-plum-800 font-semibold px-5 py-2.5 rounded-xl hover:bg-plum-100 transition">Cancel</a>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
