<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Coupon;

class CheckoutController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()
            ->addresses()
            ->select(
                'id',
                'full_name',
                'phone',
                'address',
                'city',
                'postal_code',
                'is_default'
            )
            ->orderByDesc('is_default')
            ->get();

        return view(
            'frontend.checkout.index',
            compact('addresses')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],

            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);

        $cart = auth()->user()
            ->cart()
            ->with([
                'items.product:id,name,stock'
            ])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Your cart is empty.'
                );
        }

        foreach ($cart->items as $item) {

            if (!$item->product) {
                return back()->with(
                    'error',
                    'One or more products no longer exist.'
                );
            }

            if ($item->quantity > $item->product->stock) {

                return back()->with(
                    'error',
                    "{$item->product->name} only has {$item->product->stock} item(s) in stock."
                );
            }
        }

        DB::transaction(function () use ($request, $cart) {

            $address = auth()->user()
                ->addresses()
                ->firstOrCreate(

                    [
                        'address' => $request->address,
                        'city' => $request->city,
                    ],

                    [
                        'full_name' => $request->name,
                        'phone' => $request->phone,
                        'postal_code' => $request->postal_code,
                    ]
                );

            $subtotal = $cart->items->sum(function ($item) {

                return $item->price * $item->quantity;
            });

            $discount = session('discount', 0);

            $order = Order::create([

                'user_id' => auth()->id(),

                'address_id' => $address->id,

                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . rand(1000, 9999),

                'subtotal' => $subtotal,

                'discount' => $discount,

                'total' => $subtotal - $discount,

                'status' => 'pending',

                'payment_status' => 'unpaid',

                'coupon_id' => session('coupon_id')

            ]);
            if (session()->has('coupon_id')) {

                Coupon::where('id', session('coupon_id'))
                    ->increment('used_count');
                session()->forget([
                    'coupon_id',
                    'coupon_code',
                    'discount'
                ]);
            }

            foreach ($cart->items as $item) {

                $order->items()->create([

                    'product_id' => $item->product_id,

                    'quantity' => $item->quantity,

                    'price' => $item->price,

                ]);
            }

            AdminNotification::create([

                'type' => 'order',

                'title' => 'New Order',

                'message' => 'New order #' . $order->order_number,

                'icon' => '🛒',

                'color' => 'success',

                'is_read' => false,

                'url' => route('admin.orders.show', $order),

            ]);

            $cart->items()->delete();
        });

        Cache::forget('dashboard_stats');
        Cache::forget('admin_notifications');
        Cache::forget('weekly_orders');
        Cache::forget('monthly_revenue');

        return redirect()
            ->route('order.success')
            ->with(
                'success',
                'Order placed successfully.'
            );
    }
}
