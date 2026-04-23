<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Create Order') }}</h2>
            <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Back to Orders</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('orders.store') }}" method="POST" id="order-form">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="user_id" :value="__('Customer')" />
                            <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected(old('user_id') == $customer->id)>{{ $customer->name }} ({{ $customer->email }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="menu_id" :value="__('Rice Item')" />
                            <select id="menu_id" name="menu_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select rice product</option>
                                @foreach ($menus as $menu)
                                    <option value="{{ $menu->id }}" data-price="{{ $menu->price_per_kilo }}" @selected(old('menu_id') == $menu->id)>{{ $menu->name }} - {{ $menu->category }} (₱{{ number_format($menu->price_per_kilo, 2) }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('menu_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="quantity" :value="__('Quantity (kilos)')" />
                            <x-text-input id="quantity" name="quantity" type="number" min="1" class="mt-1 block w-full" value="{{ old('quantity', 1) }}" required />
                            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label :value="__('Total Cost')" />
                            <div id="totalCost" class="mt-1 rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900">₱0.00</div>
                        </div>

                        <x-primary-button>{{ __('Place Order') }}</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const menuSelect = document.getElementById('menu_id');
        const quantityInput = document.getElementById('quantity');
        const totalCostBlock = document.getElementById('totalCost');

        function updateTotalCost() {
            const selected = menuSelect.selectedOptions[0];
            const price = selected ? Number(selected.dataset.price || 0) : 0;
            const quantity = Number(quantityInput.value || 0);
            const total = price * quantity;
            totalCostBlock.textContent = `₱${total.toFixed(2)}`;
        }

        menuSelect.addEventListener('change', updateTotalCost);
        quantityInput.addEventListener('input', updateTotalCost);
        updateTotalCost();
    </script>
</x-app-layout>
