<?php

namespace App\Services\Order;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CouponService
{
    /**
     * Validate coupon against a server-calculated order amount.
     */
    public function validate(
        string $code,
        float $orderAmount,
        ?User $user = null
    ): array {
        $code = strtoupper(trim($code));

        if ($code === '') {
            return $this->failure('Please enter a coupon code.');
        }

        if ($orderAmount < 0) {
            return $this->failure('Invalid order amount.');
        }

        $coupon = Coupon::query()
            ->whereRaw('UPPER(code) = ?', [$code])
            ->first();

        if (! $coupon) {
            return $this->failure('Invalid coupon code.');
        }

        if (! $coupon->is_active) {
            return $this->failure(
                'This coupon is currently inactive.'
            );
        }

        if (
            $coupon->start_date &&
            now()->lt($coupon->start_date)
        ) {
            return $this->failure(
                'This coupon is not active yet.'
            );
        }

        if (
            $coupon->expiry_date &&
            now()->gt($coupon->expiry_date)
        ) {
            return $this->failure(
                'This coupon has expired.'
            );
        }

        $minimumOrderAmount = (float) (
            $coupon->minimum_order_amount ?? 0
        );

        if ($orderAmount < $minimumOrderAmount) {
            return $this->failure(
                'Minimum order value of ₹' .
                number_format($minimumOrderAmount, 2) .
                ' is required for this coupon.'
            );
        }

        $usageLimit = $coupon->usage_limit !== null
            ? (int) $coupon->usage_limit
            : null;

        $usedCount = (int) (
            $coupon->used_count ?? 0
        );

        if (
            $usageLimit !== null &&
            $usedCount >= $usageLimit
        ) {
            return $this->failure(
                'This coupon usage limit has been reached.'
            );
        }

        if ($user) {

            $perUserLimit = max(
                1,
                (int) ($coupon->per_user_limit ?? 1)
            );

            $userUsageCount = CouponUsage::query()
                ->where('coupon_id', $coupon->id)
                ->where('user_id', $user->id)
                ->count();

            if ($userUsageCount >= $perUserLimit) {
                return $this->failure(
                    'You have already used this coupon the maximum allowed times.'
                );
            }

            if ($coupon->first_order_only) {

                $hasPreviousOrder = $user->orders()->exists();

                if ($hasPreviousOrder) {
                    return $this->failure(
                        'This coupon is valid only on your first order.'
                    );
                }
            }
        }

        $discount = $this->calculateDiscount(
            $coupon,
            $orderAmount
        );

        $discount = min(
            $discount,
            $orderAmount
        );

        $finalAmount = max(
            0,
            $orderAmount - $discount
        );

        return [
            'success' => true,
            'message' => 'Coupon applied successfully.',
            'coupon' => $coupon,
            'coupon_code' => $coupon->code,
            'discount_type' => $coupon->discount_type,
            'discount_value' => (float) $coupon->discount_value,
            'discount_amount' => round($discount, 2),
            'order_amount' => round($orderAmount, 2),
            'final_amount' => round($finalAmount, 2),
        ];
    }

    /**
     * Calculate discount.
     */
    private function calculateDiscount(
        Coupon $coupon,
        float $orderAmount
    ): float {

        $discountValue = (float) $coupon->discount_value;

        if ($coupon->discount_type === 'percentage') {

            $percentage = min(
                max($discountValue, 0),
                100
            );

            $discount = (
                $orderAmount * $percentage
            ) / 100;

            if ($coupon->maximum_discount !== null) {

                $maximumDiscount = max(
                    0,
                    (float) $coupon->maximum_discount
                );

                $discount = min(
                    $discount,
                    $maximumDiscount
                );
            }

            return round($discount, 2);
        }

        if ($coupon->discount_type === 'fixed') {

            return round(
                max($discountValue, 0),
                2
            );
        }

        return 0;
    }

    /**
     * Consume coupon after order is successfully created.
     */
    public function consume(
        Coupon $coupon,
        User $user,
        int $orderId,
        float $discountAmount
    ): CouponUsage {

        return DB::transaction(
            function () use (
                $coupon,
                $user,
                $orderId,
                $discountAmount
            ) {

                $lockedCoupon = Coupon::query()
                    ->whereKey($coupon->id)
                    ->lockForUpdate()
                    ->first();

                if (! $lockedCoupon) {
                    throw new RuntimeException(
                        'Coupon no longer exists.'
                    );
                }

                if (! $lockedCoupon->is_active) {
                    throw new RuntimeException(
                        'Coupon is no longer active.'
                    );
                }

                if (
                    $lockedCoupon->start_date &&
                    now()->lt($lockedCoupon->start_date)
                ) {
                    throw new RuntimeException(
                        'Coupon is not active yet.'
                    );
                }

                if (
                    $lockedCoupon->expiry_date &&
                    now()->gt($lockedCoupon->expiry_date)
                ) {
                    throw new RuntimeException(
                        'Coupon has expired.'
                    );
                }

                $usedCount = (int) (
                    $lockedCoupon->used_count ?? 0
                );

                if (
                    $lockedCoupon->usage_limit !== null &&
                    $usedCount >= (int) $lockedCoupon->usage_limit
                ) {
                    throw new RuntimeException(
                        'Coupon usage limit has been reached.'
                    );
                }

                $perUserLimit = max(
                    1,
                    (int) (
                        $lockedCoupon->per_user_limit ?? 1
                    )
                );

                $userUsageCount = CouponUsage::query()
                    ->where(
                        'coupon_id',
                        $lockedCoupon->id
                    )
                    ->where(
                        'user_id',
                        $user->id
                    )
                    ->lockForUpdate()
                    ->count();

                if ($userUsageCount >= $perUserLimit) {
                    throw new RuntimeException(
                        'You have already used this coupon the maximum allowed times.'
                    );
                }

                $existingUsage = CouponUsage::query()
                    ->where('order_id', $orderId)
                    ->first();

                if ($existingUsage) {
                    return $existingUsage;
                }

                $usage = CouponUsage::create([
                    'coupon_id' => $lockedCoupon->id,
                    'user_id' => $user->id,
                    'order_id' => $orderId,
                    'discount_amount' => round(max(0, $discountAmount), 2),
                ]);

                $lockedCoupon->increment(
                    'used_count'
                );

                return $usage;
            }
        );
    }

    private function failure(
        string $message
    ): array {
        return [
            'success' => false,
            'message' => $message,
            'discount_amount' => 0,
        ];
    }
}
