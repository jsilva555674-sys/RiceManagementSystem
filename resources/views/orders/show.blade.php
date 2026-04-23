<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Order Details') }}</h2>
            <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Back to Orders</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-6">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-lg border border-gray-200 p-4">
                            <h3 class="text-sm font-semibold text-gray-500">Customer</h3>
                            <p class="mt-2 text-gray-900">{{ $order->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4">
                            <h3 class="text-sm font-semibold text-gray-500">Rice Item</h3>
                            <p class="mt-2 text-gray-900">{{ $order->menu->name }}</p>
                            <p class="text-sm text-gray-500">{{ $order->menu->category }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-lg border border-gray-200 p-4">
                            <h3 class="text-sm font-semibold text-gray-500">Quantity</h3>
                            <p class="mt-2 text-gray-900">{{ $order->quantity }} kilos</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4">
                            <h3 class="text-sm font-semibold text-gray-500">Total Cost</h3>
                            <p class="mt-2 text-gray-900">₱{{ number_format($order->total_cost, 2) }}</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4">
                            <h3 class="text-sm font-semibold text-gray-500">Status</h3>
                            <p class="mt-2 text-gray-900">{{ $order->status }}</p>
                            <p class="text-sm text-gray-500">Payment: {{ $order->payment_status }}</p>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">
                        <h3 class="text-sm font-semibold text-gray-500">Payment History</h3>
                        @if ($order->payments->isEmpty())
                            <p class="mt-2 text-sm text-gray-500">No payments recorded yet.</p>
                        @else
                            <div class="mt-4 overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Change</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach ($order->payments as $payment)
                                            <tr>
                                                <td class="px-4 py-3 text-sm text-gray-900">{{ $payment->payment_date->format('M d, Y H:i') }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-900">₱{{ number_format($payment->amount_paid, 2) }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-900">{{ $payment->status }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-900">₱{{ number_format($payment->balance, 2) }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-900">₱{{ number_format($payment->change, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
