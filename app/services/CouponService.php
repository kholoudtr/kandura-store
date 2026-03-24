<?php

namespace App\services;

use Exception;
use App\Models\User;
use App\Models\Order;

use App\Models\Coupon;
use App\Models\CouponUsage;
use Carbon\Carbon;

class CouponService
{
    /**
     * Create a new class instance.
     */
    public function apply(string $code, Order $order, User $user)
    {
        $coupon = Coupon::where('code', $code)->firstOrFail();

        if (!$coupon->is_active) {
            throw new Exception('The Coupon Not Active.');
        }

        if ($coupon->starts_at && Carbon::now()->lt($coupon->starts_at)) {
            throw new Exception('The Coupon Dont Start Yet.');
        }

        if ($coupon->ends_at && Carbon::now()->gt($coupon->ends_at)) {
            throw new Exception('The Coupon Is Expired');
        }

        if ($coupon->usage_count >= $coupon->usage_limit) {
            throw new Exception('The Coupon Usage Limit Reached');
        }

        if (CouponUsage::where('coupon_id', $coupon->id)->where('user_id', $user->id)->exists()) {
            throw new Exception('You Already Used This Coupon');
        }

        $coupon = Coupon::where('code', $code)->firstOrFail();

        // validations ...

        if ($coupon->type === 'fixed') {
            $discount = min($coupon->amount, $order->total_price);
        } else {
            $discount = ($order->total_price * $coupon->amount) / 100;
        }

        $coupon->increment('usage_count');

        CouponUsage::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'coupon_id' => $coupon->id
        ]);

        return [
            'coupon_id'     => $coupon->id,
            'coupon_code'   => $coupon->code,
            'discount'      => $discount,
            'discount_type' => $coupon->type,
            'final_total'   => max(0, $order->total_price - $discount),
        ];
    }
}
