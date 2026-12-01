<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Expenses
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 text-red-800 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6 print:hidden">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Add Expense</h3>
                <form method="POST" action="/expenses" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    @csrf
                    <input type="text" name="item_name" placeholder="Item name"
                           value="{{ old('item_name') }}"
                           class="border-gray-300 rounded-md shadow-sm sm:col-span-2" required>
                    <input type="number" step="0.01" name="amount" placeholder="Amount"
                           value="{{ old('amount') }}"
                           class="border-gray-300 rounded-md shadow-sm" required>
                    <input type="date" name="expense_date"
                           value="{{ old('expense_date', date('Y-m-d')) }}"
                           class="border-gray-300 rounded-md shadow-sm" required>
                    <button type="submit"
                            class="sm:col-span-4 bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                        Add Expense
                    </button>
                </form>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Purchase List</h3>
                    <button onclick="window.print()"
                            class="text-sm bg-gray-100 px-3 py-1 rounded hover:bg-gray-200 print:hidden">
                        Print
                    </button>
                </div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-gray-600">
                            <th class="py-2">Item</th>
                            <th class="py-2">Amount</th>
                            <th class="py-2">Date</th>
                            <th class="py-2 print:hidden"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr class="border-b">
                                <td class="py-2">{{ $expense->item_name }}</td>
                                <td class="py-2">₱{{ number_format($expense->amount, 2) }}</td>
                                <td class="py-2">{{ $expense->expense_date }}</td>
                                <td class="py-2 print:hidden">
                                    <div class="flex items-center gap-4">
                                        <a href="/expenses/{{ $expense->id }}/edit"
                                           class="text-blue-600 hover:underline">Edit</a>
                                        <form method="POST" action="/expenses/{{ $expense->id }}"
                                              onsubmit="return confirm('Delete this expense?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-500">No expenses yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>