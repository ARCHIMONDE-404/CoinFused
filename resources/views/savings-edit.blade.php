<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Savings Entry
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
                <form method="POST" action="/savings/{{ $saving->id }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    @csrf
                    @method('PUT')
                    <select name="type" class="border-gray-300 rounded-md shadow-sm sm:col-span-2" required>
                        <option value="deposit" @selected(old('type', $saving->type) === 'deposit')>Deposit</option>
                        <option value="withdraw" @selected(old('type', $saving->type) === 'withdraw')>Withdraw</option>
                    </select>
                    <input type="number" step="0.01" name="amount" placeholder="Amount"
                           value="{{ old('amount', $saving->amount) }}"
                           class="border-gray-300 rounded-md shadow-sm" required>
                    <input type="date" name="saving_date"
                           value="{{ old('saving_date', \Carbon\Carbon::parse($saving->saving_date)->format('Y-m-d')) }}"
                           class="border-gray-300 rounded-md shadow-sm" required>
                    <div class="sm:col-span-4 flex gap-3">
                        <button type="submit"
                                class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                            Save Changes
                        </button>
                        <a href="/savings"
                           class="bg-gray-100 px-4 py-2 rounded-md hover:bg-gray-200">Cancel</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>