<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'order_number',
    'couple_id',
    'user_id',
    'plan_tier_code',
    'coupon_id',
    'coupon_code',
    'amount',
    'original_amount',
    'discount_amount',
    'status',
    'reference',
    'payment_url',
    'va_number',
    'qr_string',
    'snap_token',
    'payment_type',
    'payment_payload',
    'paid_at',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_CANCELLED = 'cancelled';

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'original_amount' => 'integer',
            'discount_amount' => 'integer',
            'payment_payload' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isFailed(): bool
    {
        return in_array($this->status, [self::STATUS_FAILED, self::STATUS_EXPIRED, self::STATUS_CANCELLED]);
    }

    public function hasDiscount(): bool
    {
        return $this->discount_amount > 0;
    }

    public function getAmountFormattedAttribute(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }

    public function getOriginalAmountFormattedAttribute(): string
    {
        $orig = $this->original_amount ?: $this->amount;

        return 'Rp '.number_format($orig, 0, ',', '.');
    }

    public function getDiscountAmountFormattedAttribute(): string
    {
        return 'Rp '.number_format($this->discount_amount, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'Lunas / Sukses',
            self::STATUS_PENDING => 'Menunggu Pembayaran',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => 'Gagal',
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::STATUS_PENDING => 'bg-amber-50 text-amber-700 border-amber-200',
            self::STATUS_EXPIRED => 'bg-stone-100 text-stone-600 border-stone-200',
            self::STATUS_CANCELLED => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-rose-50 text-rose-700 border-rose-200',
        };
    }

    public function planTier(): ?PlanTier
    {
        return PlanTier::where('code', $this->plan_tier_code)->first();
    }

    public static function generateOrderNumber(): string
    {
        return 'INV-TH-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
    }
}
