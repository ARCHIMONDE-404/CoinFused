<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-plum-900 leading-tight">
            Savings
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-5">

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium print:hidden">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm print:hidden">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Savings Balance Highlight -->
        <div class="bg-gradient-to-r from-[#EFE6FF] to-[#E2D0FD] rounded-3xl border border-plum-200 p-6 shadow-sm flex items-center justify-between gap-4 print:bg-white print:rounded-lg print:border-gray-300 print:shadow-none">
            <div>
                <p class="text-sm font-semibold text-plum-700">Current Savings Balance</p>
                <p class="mt-1 text-3xl sm:text-4xl font-extrabold text-plum-900">₱{{ number_format($balance, 2) }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-plum-500 to-plum-600 text-white flex items-center justify-center shrink-0 print:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.21 0-4 1.343-4 3s1.79 3 4 3 4 1.343 4 3-1.79 3-4 3m0-12v12m0-15v3m0 12v2" />
                </svg>
            </div>
        </div>

        <!-- Add Savings Form -->
        <div class="bg-white rounded-3xl border border-plum-200/80 shadow-sm p-5 sm:p-6 print:hidden">
            <h3 class="text-lg font-extrabold text-plum-900 mb-4 flex items-center gap-2">
                <span class="w-8 h-8 rounded-xl bg-plum-100 text-plum-600 flex items-center justify-center font-bold">+</span>
                <span>Add Savings Entry</span>
            </h3>
            <form method="POST" action="/savings" class="grid grid-cols-1 sm:grid-cols-4 gap-3 sm:gap-4">
                @csrf
                <select name="type"
                        class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm sm:col-span-2 text-plum-900"
                        required>
                    <option value="deposit" @selected(old('type') === 'deposit')>Deposit</option>
                    <option value="withdraw" @selected(old('type') === 'withdraw')>Withdraw</option>
                </select>
                <input type="number"
                       step="0.01"
                       name="amount"
                       placeholder="Amount (₱)"
                       value="{{ old('amount') }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm text-plum-900"
                       required>
                <input type="date"
                       name="saving_date"
                       value="{{ old('saving_date', date('Y-m-d')) }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm text-plum-900"
                       required>
                <button type="submit"
                        class="sm:col-span-4 bg-gradient-to-r from-plum-500 to-plum-600 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm shadow-plum-500/20 hover:from-plum-600 hover:to-plum-700 transition">
                    Add Entry
                </button>
            </form>
        </div>

        <!-- Savings History -->
        <div class="bg-white rounded-3xl border border-plum-200/80 shadow-sm p-5 sm:p-6 print:rounded-lg print:border-gray-300 print:shadow-none">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-extrabold text-plum-900">Savings History</h3>
                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold bg-plum-50 border border-plum-200 text-plum-800 px-3.5 py-1.5 rounded-xl hover:bg-plum-100 transition print:hidden">
                    <svg class="w-4 h-4 text-plum-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v6H6v-6z" />
                    </svg>
                    <span>Print</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-plum-100 text-xs uppercase tracking-wider text-plum-500">
                            <th class="py-3 pr-4">Type</th>
                            <th class="py-3 pr-4">Amount</th>
                            <th class="py-3 pr-4">Date</th>
                            <th class="py-3 text-right print:hidden">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-plum-100 text-sm">
                        @forelse ($savings as $saving)
                            <tr class="hover:bg-plum-50/50 transition">
                                <td class="py-3 pr-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold capitalize {{ $saving->type === 'deposit' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $saving->type }}
                                    </span>
                                </td>
                                <td class="py-3 pr-4 font-bold {{ $saving->type === 'deposit' ? 'text-emerald-600' : 'text-rose-500' }}">
                                    {{ $saving->type === 'deposit' ? '+' : '-' }}₱{{ number_format($saving->amount, 2) }}
                                </td>
                                <td class="py-3 pr-4 text-plum-600 whitespace-nowrap">{{ $saving->saving_date }}</td>
                                <td class="py-3 text-right print:hidden">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="/savings/{{ $saving->id }}/edit"
                                           class="text-plum-600 font-semibold hover:text-plum-800 hover:underline">Edit</a>
                                        <form method="POST" action="/savings/{{ $saving->id }}"
                                              onsubmit="return confirm('Delete this entry?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-rose-500 font-semibold hover:text-rose-700 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-plum-500">No savings yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
