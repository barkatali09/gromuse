<?php

namespace App\Services;

use App\Models\Coupon;
use Carbon\Carbon;

class CouponService
{
    public function apply(string $code, float $subtotal)
    {
        $coupon = Coupon::where('code', strtoupper($code))
            ->where('status', true)
            ->first();

        if (!$coupon) {
            return [
                'success' => false,
                'message' => 'Invalid coupon.'
            ];
        }

        $today = Carbon::today();

        if (
            $today->lt($coupon->start_date) ||
            $today->gt($coupon->end_date)
        ) {

            return [
                'success' => false,
                'message' => 'Coupon expired.'
            ];
        }

        if ($subtotal < $coupon->minimum_amount) {

            return [
                'success' => false,
                'message' => 'Minimum order amount not reached.'
            ];
        }

        if (
            $coupon->usage_limit &&
            $coupon->used_count >= $coupon->usage_limit
        ) {

            return [
                'success' => false,
                'message' => 'Coupon usage exceeded.'
            ];
        }

        if ($coupon->type == 'fixed') {

            $discount = $coupon->value;
        } else {

            $discount =
                ($subtotal * $coupon->value) / 100;

            if ($coupon->maximum_discount) {

                $discount =
                    min(
                        $discount,
                        $coupon->maximum_discount
                    );
            }
        }

        return [

            'success' => true,

            'coupon' => $coupon,

            'discount' => $discount

        ];
    }
}
