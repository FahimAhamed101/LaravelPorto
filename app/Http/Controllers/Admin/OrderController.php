<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    /**
     * Display all customer orders.
     */
    public function index(): View
    {
        $orders = Order::with(['products', 'user', 'coupon'])
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Mark an order as delivered.
     */
    public function update(Order $order): RedirectResponse
    {
        $order->update([
            'delivered_at' => now(),
        ]);

        return to_route('admin.orders.index')->with('success', 'Order marked as delivered successfully');
    }

    /**
     * Delete an order.
     */
    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return to_route('admin.orders.index')->with('success', 'Order deleted successfully');
    }
}
