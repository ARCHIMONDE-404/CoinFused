<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Expense
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if ($errors->any())
                <div class="bg-red-100 text-red-800 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="/expenses/{{ $expense->id }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    @csrf
                    @method('PUT')
                    <input type="text" name="item_name" placeholder="Item name"
                           value="{{ old('item_name', $expense->item_name) }}"
                           class="border-gray-300 rounded-md shadow-sm sm:col-span-2" required>
                    <input type="number" step="0.01" name="amount" placeholder="Amount"
                           value="{{ old('amount', $expense->amount) }}"
                           class="border-gray-300 rounded-md shadow-sm" required>
                    <input type="date" name="expense_date"
                           value="{{ old('expense_date', \Carbon\Carbon::parse($expense->expense_date)->format('Y-m-d')) }}"
                           class="border-gray-300 rounded-md shadow-sm" required>
                    <div class="sm:col-span-4 flex gap-3">
                        <button type="submit"
                                class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                            Save Changes
                        </button>
                        <a href="/expenses"
                           class="bg-gray-100 px-4 py-2 rounded-md hover:bg-gray-200">Cancel</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>