<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /** Order form. The dropdown lists every available menu item. */
    public function create()
    {
        $menuItems = MenuItem::where('is_available', true)
            ->orderBy('name')
            ->get();

        return view('order', compact('menuItems'));
    }

    /** Validate the form, save the order, then go to the status page. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100', "regex:/^[\pL\s.'-]+$/u"],
            'phone'         => ['required', 'regex:/^(09|\+639)\d{9}$/'],
            'pickup_time'   => [
                'bail', 'required', 'date_format:H:i',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (Carbon::createFromFormat('H:i', $value)->lt(now()->startOfMinute())) {
                        $fail('Pick a time that has not passed yet.');
                    }
                },
            ],
            'items'                => ['required', 'array', 'min:1', 'max:20'],
            'items.*.menu_item_id' => [
                'required', 'integer', 'distinct',
                Rule::exists('menu_items', 'id')->where('is_available', true),
            ],
            'items.*.quantity'     => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'customer_name.required' => 'Please enter your name.',
            'customer_name.regex'    => 'Use letters, spaces, dots, apostrophes and dashes only.',
            'phone.required'         => 'Please enter your phone number.',
            'phone.regex'            => 'Enter a valid mobile number, like 09123456789.',
            'pickup_time.required'   => 'Please choose a pickup time.',
            'pickup_time.date_format' => 'Please choose a valid pickup time.',
            'items.required'         => 'Add at least one item to your order.',
            'items.min'              => 'Add at least one item to your order.',
            'items.*.menu_item_id.required' => 'Choose an item for this row.',
            'items.*.menu_item_id.exists'   => 'That item is not available right now.',
            'items.*.menu_item_id.distinct' => 'You picked this item twice. Change its quantity instead.',
            'items.*.quantity.required'     => 'Enter a quantity.',
            'items.*.quantity.integer'      => 'Quantity must be a whole number.',
            'items.*.quantity.min'          => 'Quantity must be at least 1.',
            'items.*.quantity.max'          => 'You can order up to 20 of one item.',
        ]);

        $order = $this->saveOrder($data);

        // Session use #1: remember the name (it pre-fills the next order form).
        // Session use #2: remember which order is "yours" so only you can open its status page.
        session([
            'customer_name' => $data['customer_name'],
            'last_order_id' => $order->id,
        ]);

        // Session use #3: flash message, shown once on the status page (and it triggers the pop up).
        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Your order has been placed!');
    }

    /** Order Status page. Only the visitor who just placed the order can open it. */
    public function show(Order $order)
    {
        abort_unless((int) session('last_order_id') === (int) $order->id, 404);

        $order->load('items.menuItem');

        return view('order-status', compact('order'));
    }

        private function saveOrder(array $data): Order
    {
        // Saved together or not at all
        return DB::transaction(function () use ($data) {
            $menuItems = MenuItem::whereIn('id', collect($data['items'])->pluck('menu_item_id'))
                ->where('is_available', true)
                ->get()
                ->keyBy('id');

            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'phone'         => $data['phone'],
                'pickup_time'   => $data['pickup_time'],
                'status'        => 'pending',
            ]);

            foreach ($data['items'] as $line) {
                $menuItem = $menuItems->get((int) $line['menu_item_id']);

                if (! $menuItem) {
                    throw ValidationException::withMessages([
                        'items' => 'One of your items is no longer available. Please check your order and try again.',
                    ]);
                }

                $order->items()->create([
                    'menu_item_id' => $menuItem->id,
                    'quantity'     => (int) $line['quantity'],
                    'unit_price'   => $menuItem->price,
                ]);
            }

            return $order;
        });
    }

}
