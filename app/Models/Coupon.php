<?php

namespace App\Models;

use Database\Factories\CouponFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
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
    'target_user_type',
    'target_roles',
    'target_plan_tiers',
    'max_uses_total',
    'max_uses_per_user',
    'used_count',
    'starts_at',
    'expires_at',
    'is_active',
])]
class Coupon extends Model
{
    /** @use HasFactory<CouponFactory> */
    use HasFactory;

    public const TYPE_PERCENTAGE = 'percentage';

    public const TYPE_FIXED = 'fixed';

    public const TARGET_ALL = 'all';

    public const TARGET_NEW_USERS = 'new_users_only';

    public const TARGET_OLD_USERS = 'old_users_only';

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'max_discount_amount' => 'integer',
            'min_order_amount' => 'integer',
            'target_roles' => 'array',
            'target_plan_tiers' => 'array',
            'max_uses_total' => 'integer',
            'max_uses_per_user' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope query to only active and non-expired coupons.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isStarted(): bool
    {
        return $this->starts_at === null || $this->starts_at->isPast();
    }

    public function hasQuotaLeft(): bool
    {
        return $this->max_uses_total === null || $this->used_count < $this->max_uses_total;
    }

    public function isPercentage(): bool
    {
        return $this->discount_type === self::TYPE_PERCENTAGE;
    }

    public function isFixed(): bool
    {
        return $this->discount_type === self::TYPE_FIXED;
    }

    /**
     * Calculate discount amount for a given order base amount.
     */
    public function calculateDiscount(int $orderAmount): int
    {
        if ($orderAmount <= 0) {
            return 0;
        }

        if ($this->isPercentage()) {
            $discount = (int) round(($orderAmount * $this->discount_value) / 100);
            if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
                $discount = $this->max_discount_amount;
            }

            return min($orderAmount, max(0, $discount));
        }

        // Fixed discount
        return min($orderAmount, max(0, (int) $this->discount_value));
    }

    /**
     * Human-friendly formatted discount label.
     */
    public function getDiscountLabelAttribute(): string
    {
        if ($this->isPercentage()) {
            $label = $this->discount_value.'%';
            if ($this->max_discount_amount) {
                $label .= ' (Maks. Rp '.number_format($this->max_discount_amount, 0, ',', '.').')';
            }

            return $label;
        }

        return 'Rp '.number_format($this->discount_value, 0, ',', '.');
    }

    /**
     * Human-friendly formatted minimum order.
     */
    public function getMinOrderFormattedAttribute(): string
    {
        return $this->min_order_amount > 0
            ? 'Rp '.number_format($this->min_order_amount, 0, ',', '.')
            : 'Tanpa Min.';
    }

    /**
     * Status badge string.
     */
    public function getStatusLabelAttribute(): string
    {
        if (! $this->is_active) {
            return 'Nonaktif';
        }
        if ($this->isExpired()) {
            return 'Kedaluwarsa';
        }
        if (! $this->isStarted()) {
            return 'Belum Mulai';
        }
        if (! $this->hasQuotaLeft()) {
            return 'Kuota Habis';
        }

        return 'Aktif';
    }

    public function getStatusColorAttribute(): string
    {
        if (! $this->is_active) {
            return 'bg-stone-100 text-stone-600 border-stone-200';
        }
        if ($this->isExpired() || ! $this->hasQuotaLeft()) {
            return 'bg-rose-50 text-rose-700 border-rose-200';
        }
        if (! $this->isStarted()) {
            return 'bg-amber-50 text-amber-700 border-amber-200';
        }

        return 'bg-emerald-50 text-emerald-700 border-emerald-200';
    }
}
