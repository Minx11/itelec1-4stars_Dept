<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    private const STATUSES = ['pending', 'preparing', 'ready', 'completed', 'cancelled'];

    public function index(): View
    {
        $orders = Order::with('items.menuItem')
            ->latest()
            ->get();

        return view('admin.orders.index', [
            'orders'   => $orders,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Order #{$order->id} updated to {$validated['status']}.");
    }
}
