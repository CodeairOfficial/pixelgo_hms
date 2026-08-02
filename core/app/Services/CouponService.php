<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponRedemption;
use Illuminate\Support\Facades\DB;

class CouponService
{
    /**
     * Validate and apply coupon to an order.
     */
    public function applyCoupon(string $code, float $orderAmount, int $ownerId, ?int $outletId = null, ?string $guestPhone = null): array
    {
        $coupon = Coupon::where('owner_id', $ownerId)
            ->where('code', strtoupper(trim($code)))
            ->first();

        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid promo coupon code.'];
        }

        if (!$coupon->isValidForOrder($orderAmount, $outletId)) {
            return ['success' => false, 'message' => 'Coupon is not applicable or has expired for this order.'];
        }

        $discount = $coupon->calculateDiscount($orderAmount);

        return [
            'success' => true,
            'coupon' => $coupon,
            'code' => $coupon->code,
            'discount' => $discount,
            'final_amount' => round(max(0, $orderAmount - $discount), 2),
        ];
    }

    /**
     * Record coupon redemption post order checkout.
     */
    public function recordRedemption(int $couponId, int $ownerId, ?int $outletId, string $orderType, ?int $orderId, float $orderAmount, float $discountApplied, ?string $guestPhone = null): void
    {
        DB::transaction(function () use ($couponId, $ownerId, $outletId, $orderType, $orderId, $orderAmount, $discountApplied, $guestPhone) {
            CouponRedemption::create([
                'coupon_id' => $couponId,
                'owner_id' => $ownerId,
                'outlet_id' => $outletId,
                'order_type' => $orderType,
                'order_id' => $orderId,
                'order_amount' => $orderAmount,
                'discount_applied' => $discountApplied,
                'guest_phone' => $guestPhone,
            ]);

            Coupon::where('id', $couponId)->increment('used_count');
        });
    }
}
