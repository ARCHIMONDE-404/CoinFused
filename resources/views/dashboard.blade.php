<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Money Summary</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex justify-between items-center print:hidden">
                <form method="GET" action="/dashboard" class="flex gap-2">
                    <input type="month" name="month" value="{{ $month }}" class="border-gray-300 rounded-md shadow-sm">
                    <button class="bg-gray-800 text-white px-4 py-2 rounded-md">View</button>
                </form>
                <button onclick="window.print()" class="bg-gray-100 px-3 py-2 rounded hover:bg-gray-200">Print</button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white shadow sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Total Available</p>
                    <p class="text-xl font-semibold">₱{{ number_format($available, 2) }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Total Expenses</p>
                    <p class="text-xl font-semibold">₱{{ number_format($totalExpenses, 2) }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Savings (net)</p>
                    <p class="text-xl font-semibold">₱{{ number_format($netSavings, 2) }}</p>
                </div>
                <div class="bg-white shadow sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Remaining</p>
                    <p class="text-xl font-semibold {{ $remaining < 0 ? 'text-red-600' : 'text-green-600' }}">
                        ₱{{ number_format($remaining, 2) }}
                    </p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-3">Your Money</h3>
                    <div class="flex justify-between border-b py-2">
                        <span>Monthly money</span><span>₱{{ number_format($monthly, 2) }}</span>
                    </div>
                    @foreach ($incomes as $income)
                        <div class="flex justify-between border-b py-2">
                            <span>{{ $income->source }} <span class="text-gray-400 text-sm">({{ $income->income_date }})</span></span>
                            <span>₱{{ number_format($income->amount, 2) }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between py-2 font-semibold">
                        <span>Total</span><span>₱{{ number_format($available, 2) }}</span>
                    </div>
                </div>

                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-3">Where Your Money Went</h3>
                    @forelse ($expenses as $expense)
                        <div class="flex justify-between border-b py-2">
                            <span>{{ $expense->item_name }} <span class="text-gray-400 text-sm">({{ $expense->expense_date }})</span></span>
                            <span>₱{{ number_format($expense->amount, 2) }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500 py-2">No expenses this month.</p>
                    @endforelse
                    <div class="flex justify-between py-2 font-semibold">
                        <span>Total</span><span>₱{{ number_format($totalExpenses, 2) }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>