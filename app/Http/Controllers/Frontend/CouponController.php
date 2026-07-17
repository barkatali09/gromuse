<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))
            ->where('status', 1)
            ->first();

        if (!$coupon) {
            return back()->with('error', 'Invalid coupon code.');
        }

        if ($coupon->start_date && now()->lt($coupon->start_date)) {
            return back()->with('error', 'This coupon is not active yet.');
        }

        if ($coupon->end_date && now()->gt($coupon->end_date)) {
            return back()->with('error', 'This coupon has expired.');
        }

        if (
            $coupon->usage_limit &&
            $coupon->used_count >= $coupon->usage_limit
        ) {
            return back()->with('error', 'Coupon usage limit reached.');
        }

        $cart = auth()->user()
            ->cart()
            ->with('items')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        $subtotal = $cart->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        if ($subtotal < $coupon->minimum_amount) {
            return back()->with(
                'error',
                'Minimum order amount is $' . number_format($coupon->minimum_amount, 2)
            );
        }

        if ($coupon->type == 'percent') {

            $discount = ($subtotal * $coupon->value) / 100;

            if (
                $coupon->maximum_discount &&
                $discount > $coupon->maximum_discount
            ) {
                $discount = $coupon->maximum_discount;
            }
        } else {

            $discount = $coupon->value;
        }

        if ($discount > $subtotal) {
            $discount = $subtotal;
        }

        session([
            'coupon_id'   => $coupon->id,
            'coupon_code' => $coupon->code,
            'discount'    => $discount,
        ]);

        return back()->with(
            'success',
            'Coupon applied successfully.'
        );
    }
}
