<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-plum-900 leading-tight">
            Monthly Money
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

        <!-- Set Monthly Money Form -->
        <div class="bg-white rounded-3xl border border-plum-200/80 shadow-sm p-5 sm:p-6 print:hidden">
            <h3 class="text-lg font-extrabold text-plum-900 mb-4 flex items-center gap-2">
                <span class="w-8 h-8 rounded-xl bg-plum-100 text-plum-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h13a2 2 0 012 2v2h-5a2 2 0 000 4h5v4a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                    </svg>
                </span>
                <span>Set Monthly Money</span>
            </h3>
            <form method="POST" action="/monthly-money" class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                @csrf
                <input type="month"
                       name="month"
                       value="{{ old('month', date('Y-m')) }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm text-plum-900"
                       required>
                <input type="number"
                       step="0.01"
                       name="amount"
                       placeholder="Amount (₱)"
                       value="{{ old('amount') }}"
                       class="border-plum-200 focus:border-plum-500 focus:ring-plum-500 rounded-xl shadow-sm text-plum-900"
                       required>
                <button type="submit"
                        class="bg-gradient-to-r from-plum-500 to-plum-600 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm shadow-plum-500/20 hover:from-plum-600 hover:to-plum-700 transition">
                    Save
                </button>
            </form>
        </div>

        <!-- Monthly Money History -->
        <div class="bg-white rounded-3xl border border-plum-200/80 shadow-sm p-5 sm:p-6 print:rounded-lg print:border-gray-300 print:shadow-none">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-extrabold text-plum-900">History</h3>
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
                            <th class="py-3 pr-4">Month</th>
                            <th class="py-3">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-plum-100 text-sm">
                        @forelse ($records as $record)
                            <tr class="hover:bg-plum-50/50 transition">
                                <td class="py-3 pr-4 font-semibold text-plum-900">
                                    {{ \Carbon\Carbon::parse($record->month)->format('F Y') }}
                                </td>
                                <td class="py-3 font-bold text-plum-800">
                                    ₱{{ number_format($record->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-8 text-center text-plum-500">Nothing set yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
