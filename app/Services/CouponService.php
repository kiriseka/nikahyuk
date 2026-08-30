<?php

namespace App\Services;

use App\Models\Couple;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\PlanTier;
use App\Models\User;

class CouponService
{
    /**
     * Validate a coupon code for a given couple and target plan tier.
     *
     * @return array{
     *     valid: bool,
     *     message: string,
     *     coupon?: Coupon,
     *     coupon_id?: int,
     *     coupon_code?: string,
     *     coupon_name?: string,
     *     discount_label?: string,
     *     original_amount?: int,
     *     original_amount_formatted?: string,
     *     discount_amount?: int,
     *     discount_amount_formatted?: string,
     *     final_amount?: int,
     *     final_amount_formatted?: string,
     *     is_free?: bool
     * }
     */
    public function validateCoupon(string $code, Couple $couple, PlanTier $tier, ?User $user = null): array
    {
        $cleanCode = strtoupper(trim($code));

        if (empty($cleanCode)) {
            return [
                'valid' => false,
                'message' => 'Silakan masukkan kode kupon.',
            ];
        }

        /** @var Coupon|null $coupon */
        $coupon = Coupon::where('code', $cleanCode)->first();

        if (! $coupon) {
            return [
                'valid' => false,
                'message' => 'Kode kupon "'.$cleanCode.'" tidak ditemukan.',
            ];
        }

        // 1. Active status
        if (! $coupon->is_active) {
            return [
                'valid' => false,
                'message' => 'Kupon "'.$coupon->code.'" saat ini sedang dinonaktifkan.',
            ];
        }

        // 2. Start date
        if (! $coupon->isStarted()) {
            return [
                'valid' => false,
                'message' => 'Kupon "'.$coupon->code.'" belum dapat digunakan (periode promo belum dimulai).',
            ];
        }

        // 3. Expiration date
        if ($coupon->isExpired()) {
            return [
                'valid' => false,
                'message' => 'Kupon "'.$coupon->code.'" telah kedaluwarsa pada '.$coupon->expires_at?->translatedFormat('d F Y, H:i').' WIB.',
            ];
        }

        // 4. Global quota limit
        if (! $coupon->hasQuotaLeft()) {
            return [
                'valid' => false,
                'message' => 'Kuota penggunaan kupon "'.$coupon->code.'" telah habis.',
            ];
        }

        // 5. Minimum order amount
        $orderAmount = (int) $tier->price;
        if ($orderAmount < $coupon->min_order_amount) {
            return [
                'valid' => false,
                'message' => 'Minimal transaksi untuk menggunakan kupon ini adalah '.$coupon->min_order_formatted.'.',
            ];
        }

        // 6. Target Plan Tiers
        if (! empty($coupon->target_plan_tiers) && is_array($coupon->target_plan_tiers)) {
            if (! in_array($tier->code, $coupon->target_plan_tiers)) {
                $allowedTierNames = collect($coupon->target_plan_tiers)->map(fn ($c) => ucfirst($c))->implode(', ');

                return [
                    'valid' => false,
                    'message' => 'Kupon ini hanya berlaku untuk paket: '.$allowedTierNames.'.',
                ];
            }
        }

        // 7. Target User Roles (e.g. couple, wo, vendor)
        if ($user && ! empty($coupon->target_roles) && is_array($coupon->target_roles)) {
            if (! in_array('all', $coupon->target_roles) && ! in_array($user->role, $coupon->target_roles)) {
                return [
                    'valid' => false,
                    'message' => 'Kupon ini tidak dapat digunakan untuk role akun Anda ('.$user->role.').',
                ];
            }
        }

        // 8. Target User Types (new_users_only vs old_users_only)
        if ($coupon->target_user_type === Coupon::TARGET_NEW_USERS) {
            $hasPriorPaidOrder = Order::where(function ($q) use ($user, $couple) {
                if ($user) {
                    $q->where('user_id', $user->id);
                }
                $q->orWhere('couple_id', $couple->id);
            })
                ->where('status', Order::STATUS_PAID)
                ->exists();

            if ($hasPriorPaidOrder || $couple->plan !== PlanTier::CODE_FREE) {
                return [
                    'valid' => false,
                    'message' => 'Kupon ini hanya berlaku untuk pengguna baru (transaksi upgrade pertama).',
                ];
            }
        } elseif ($coupon->target_user_type === Coupon::TARGET_OLD_USERS) {
            $isOldUser = ($user && $user->created_at->diffInDays(now()) >= 3)
                || Order::where('couple_id', $couple->id)->exists();

            if (! $isOldUser) {
                return [
                    'valid' => false,
                    'message' => 'Kupon ini khusus diperuntukkan bagi pengguna lama.',
                ];
            }
        }

        // 9. Per-User Usage Limit
        if ($coupon->max_uses_per_user > 0) {
            $userUsageCount = CouponUsage::where('coupon_id', $coupon->id)
                ->where(function ($q) use ($user, $couple) {
                    if ($user) {
                        $q->where('user_id', $user->id);
                    }
                    $q->orWhere('couple_id', $couple->id);
                })
                ->count();

            if ($userUsageCount >= $coupon->max_uses_per_user) {
                return [
                    'valid' => false,
                    'message' => 'Anda telah mencapai batas maksimal penggunaan kupon ini ('.$coupon->max_uses_per_user.'x).',
                ];
            }
        }

        // Calculate discount
        $discountAmount = $coupon->calculateDiscount($orderAmount);
        $finalAmount = max(0, $orderAmount - $discountAmount);

        return [
            'valid' => true,
            'message' => 'Kupon "'.$coupon->code.'" berhasil diterapkan!',
            'coupon' => $coupon,
            'coupon_id' => $coupon->id,
            'coupon_code' => $coupon->code,
            'coupon_name' => $coupon->name,
            'discount_label' => $coupon->discount_label,
            'original_amount' => $orderAmount,
            'original_amount_formatted' => 'Rp '.number_format($orderAmount, 0, ',', '.'),
            'discount_amount' => $discountAmount,
            'discount_amount_formatted' => 'Rp '.number_format($discountAmount, 0, ',', '.'),
            'final_amount' => $finalAmount,
            'final_amount_formatted' => 'Rp '.number_format($finalAmount, 0, ',', '.'),
            'is_free' => ($finalAmount === 0),
        ];
    }

    /**
     * Record usage of a coupon for a specific order.
     */
    public function recordUsage(Coupon $coupon, Order $order, Couple $couple, ?User $user = null): CouponUsage
    {
        $usage = CouponUsage::create([
            'coupon_id' => $coupon->id,
            'order_id' => $order->id,
            'user_id' => $user?->id ?? $order->user_id,
            'couple_id' => $couple->id,
            'discount_amount' => $order->discount_amount,
            'final_amount' => $order->amount,
            'used_at' => now(),
        ]);

        $coupon->increment('used_count');

        return $usage;
    }
}
