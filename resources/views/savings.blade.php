<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Savings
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

            <div class="bg-white shadow sm:rounded-lg p-6">
                <p class="text-gray-600">Savings balance</p>
                <p class="text-3xl font-semibold text-gray-900">₱{{ number_format($balance, 2) }}</p>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6 print:hidden">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Add Savings Entry</h3>
                <form method="POST" action="/savings" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    @csrf
                    <select name="type" class="border-gray-300 rounded-md shadow-sm sm:col-span-2" required>
                        <option value="deposit" @selected(old('type') === 'deposit')>Deposit</option>
                        <option value="withdraw" @selected(old('type') === 'withdraw')>Withdraw</option>
                    </select>
                    <input type="number" step="0.01" name="amount" placeholder="Amount"
                           value="{{ old('amount') }}"
                           class="border-gray-300 rounded-md shadow-sm" required>
                    <input type="date" name="saving_date"
                           value="{{ old('saving_date', date('Y-m-d')) }}"
                           class="border-gray-300 rounded-md shadow-sm" required>
                    <button type="submit"
                            class="sm:col-span-4 bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                        Add Entry
                    </button>
                </form>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Savings History</h3>
                    <button onclick="window.print()"
                            class="text-sm bg-gray-100 px-3 py-1 rounded hover:bg-gray-200 print:hidden">
                        Print
                    </button>
                </div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-gray-600">
                            <th class="py-2">Type</th>
                            <th class="py-2">Amount</th>
                            <th class="py-2">Date</th>
                            <th class="py-2 print:hidden"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($savings as $saving)
                            <tr class="border-b">
                                <td class="py-2 capitalize">{{ $saving->type }}</td>
                                <td class="py-2">₱{{ number_format($saving->amount, 2) }}</td>
                                <td class="py-2">{{ $saving->saving_date }}</td>
                                <td class="py-2 print:hidden">
                                    <div class="flex items-center gap-4">
                                        <a href="/savings/{{ $saving->id }}/edit"
                                           class="text-blue-600 hover:underline">Edit</a>
                                        <form method="POST" action="/savings/{{ $saving->id }}"
                                              onsubmit="return confirm('Delete this entry?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-500">No savings yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>