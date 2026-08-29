<?php

namespace App\Models;

use Database\Factories\CouponFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'name',
    'description',
    'discount_type',
    'discount_value',
    'max_discount_amount',
    'min_order_amount',
    'applicable_plans',
    'usage_limit',
    'used_count',
    'usage_limit_per_user',
    'expires_at',
    'is_active',
])]
class Coupon extends Model
{
    /** @use HasFactory<CouponFactory> */
    use HasFactory;

    public const TYPE_PERCENTAGE = 'percentage';

    public const TYPE_FIXED = 'fixed';

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'max_discount_amount' => 'integer',
            'min_order_amount' => 'integer',
            'applicable_plans' => 'array',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'usage_limit_per_user' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Validate coupon applicability for a given plan and user.
     *
     * @return array{valid: bool, discount_amount: int, final_amount: int, message: string}
     */
    public function validateFor(PlanTier $tier, ?User $user = null): array
    {
        $basePrice = (int) $tier->price;

        if (! $this->is_active) {
            return [
                'valid' => false,
                'discount_amount' => 0,
                'final_amount' => $basePrice,
                'message' => 'Kupon diskon ini sedang tidak aktif.',
            ];
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return [
                'valid' => false,
                'discount_amount' => 0,
                'final_amount' => $basePrice,
                'message' => 'Masa berlaku kupon diskon ini telah berakhir.',
            ];
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return [
                'valid' => false,
                'discount_amount' => 0,
                'final_amount' => $basePrice,
                'message' => 'Kuota penggunaan kupon ini telah habis.',
            ];
        }

        if (! empty($this->applicable_plans) && ! in_array(strtolower($tier->code), array_map('strtolower', $this->applicable_plans), true)) {
            return [
                'valid' => false,
                'discount_amount' => 0,
                'final_amount' => $basePrice,
                'message' => 'Kupon ini hanya berlaku untuk paket: '.implode(', ', array_map('ucfirst', $this->applicable_plans)).'.',
            ];
        }

        if ($basePrice < $this->min_order_amount) {
            $minFormatted = 'Rp '.number_format($this->min_order_amount, 0, ',', '.');

            return [
                'valid' => false,
                'discount_amount' => 0,
                'final_amount' => $basePrice,
                'message' => "Minimal transaksi untuk menggunakan kupon ini adalah {$minFormatted}.",
            ];
        }

        if ($user && $this->usage_limit_per_user !== null) {
            $userUsage = Order::where('user_id', $user->id)
                ->where('coupon_id', $this->id)
                ->where('status', Order::STATUS_PAID)
                ->count();

            if ($userUsage >= $this->usage_limit_per_user) {
                return [
                    'valid' => false,
                    'discount_amount' => 0,
                    'final_amount' => $basePrice,
                    'message' => 'Anda telah mencapai batas maksimal penggunaan kupon ini.',
                ];
            }
        }

        $discountAmount = $this->calculateDiscount($basePrice);
        $finalAmount = max(0, $basePrice - $discountAmount);

        return [
            'valid' => true,
            'discount_amount' => $discountAmount,
            'final_amount' => $finalAmount,
            'message' => 'Kupon berhasil diterapkan!',
        ];
    }

    /**
     * Calculate discount amount in IDR given a base amount.
     */
    public function calculateDiscount(int $baseAmount): int
    {
        if ($this->discount_type === self::TYPE_PERCENTAGE) {
            $discount = (int) round(($baseAmount * $this->discount_value) / 100);
            if ($this->max_discount_amount !== null && $discount > $this->max_discount_amount) {
                $discount = $this->max_discount_amount;
            }

            return min($baseAmount, $discount);
        }

        // Fixed amount discount
        return min($baseAmount, (int) $this->discount_value);
    }

    /**
     * Increment coupon used count.
     */
    public function incrementUsage(): void
    {
        $this->increment('used_count');
    }
}
