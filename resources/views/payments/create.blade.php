<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Record Payment') }}</h2>
            <a href="{{ route('payments.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Back to Payments</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('payments.store') }}" method="POST" id="payment-form">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="order_id" :value="__('Order')" />
                            <select id="order_id" name="order_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select order</option>
                                @foreach ($orders as $order)
                                    <option value="{{ $order->id }}" data-due="{{ number_format(max($order->total_cost - $order->payments->sum('amount_paid'), 2), 2, '.', '') }}" @selected(old('order_id') == $order->id)>
                                        #{{ $order->id }} - {{ $order->user->name }} - {{ $order->menu->name }} (Due: ₱{{ number_format(max($order->total_cost - $order->payments->sum('amount_paid'), 0), 2) }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('order_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="amount_paid" :value="__('Amount Paid')" />
                            <x-text-input id="amount_paid" name="amount_paid" type="number" step="0.01" class="mt-1 block w-full" value="{{ old('amount_paid') }}" required />
                            <x-input-error :messages="$errors->get('amount_paid')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label :value="__('Remaining Due')" />
                            <div id="remainingDue" class="mt-1 rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900">₱0.00</div>
                        </div>

                        <x-primary-button>{{ __('Save Payment') }}</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const orderSelect = document.getElementById('order_id');
        const remainingDue = document.getElementById('remainingDue');

        function updateRemainingDue() {
            const selected = orderSelect.selectedOptions[0];
            const due = selected ? Number(selected.dataset.due || 0) : 0;
            remainingDue.textContent = `₱${due.toFixed(2)}`;
        }

        orderSelect.addEventListener('change', updateRemainingDue);
        updateRemainingDue();
    </script>
</x-app-layout>
