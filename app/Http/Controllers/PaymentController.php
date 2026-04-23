<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with('order.menu', 'order.user')->orderBy('created_at', 'desc')->paginate(12);

        return view('payments.index', compact('payments'));
    }

    public function create(): View
    {
        $orders = Order::with('menu', 'user')->orderBy('created_at', 'desc')->get();

        return view('payments.create', compact('orders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'amount_paid' => ['required', 'numeric', 'min:0.01'],
        ]);

        $order = Order::with('payments')->findOrFail($validated['order_id']);
        $totalPaid = $order->payments->sum('amount_paid');
        $due = max($order->total_cost - $totalPaid, 0);

        $amountPaid = $validated['amount_paid'];
        $paymentAmount = min($amountPaid, $due);
        $change = max($amountPaid - $due, 0);
        $newTotalPaid = $totalPaid + $paymentAmount;
        $balance = max($order->total_cost - $newTotalPaid, 0);

        $status = $newTotalPaid >= $order->total_cost ? 'Paid' : ($newTotalPaid > 0 ? 'Partial' : 'Unpaid');

        Payment::create([
            'order_id' => $order->id,
            'amount_paid' => $amountPaid,
            'status' => $status,
            'change' => $change,
            'balance' => $balance,
            'payment_date' => now(),
        ]);

        $order->update(['payment_status' => $status]);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }
}
