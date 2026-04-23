<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['user', 'menu'])->orderBy('created_at', 'desc')->paginate(12);

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $menus = Menu::orderBy('name')->get();
        $customers = User::orderBy('name')->get();

        return view('orders.create', compact('menus', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'menu_id' => ['required', 'exists:menus,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);

        if ($validated['quantity'] > $menu->stock) {
            return back()->withInput()->withErrors(['quantity' => 'Not enough stock available for the selected rice item.']);
        }

        $totalCost = $validated['quantity'] * $menu->price_per_kilo;
        $order = Order::create([
            'user_id' => $validated['user_id'],
            'menu_id' => $validated['menu_id'],
            'quantity' => $validated['quantity'],
            'total_cost' => $totalCost,
            'status' => 'Pending',
            'payment_status' => 'Unpaid',
        ]);

        $menu->decrement('stock', $validated['quantity']);

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'menu', 'payments']);

        return view('orders.show', compact('order'));
    }
}
