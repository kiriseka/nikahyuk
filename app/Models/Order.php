<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_number',
    'couple_id',
    'user_id',
    'plan_tier_code',
    'amount',
    'original_amount',
    'discount_amount',
    'coupon_id',
    'coupon_code',
    'status',
    'snap_token',
    'payment_type',
    'mayar_invoice_id',
    'mayar_transaction_id',
    'mayar_payment_link',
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

    public function planTier(): ?PlanTier
    {
        return PlanTier::getFor($this->plan_tier_code);
    }

    public function getAmountFormattedAttribute(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }

    public function getOriginalAmountFormattedAttribute(): string
    {
        $orig = $this->original_amount ?? $this->amount;

        return 'Rp '.number_format($orig, 0, ',', '.');
    }

    public function getDiscountAmountFormattedAttribute(): string
    {
        return 'Rp '.number_format($this->discount_amount ?? 0, 0, ',', '.');
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function getPaymentTypeLabelAttribute(): string
    {
        if (empty($this->payment_type)) {
            return 'Mayar Gateway';
        }

        return match (strtolower($this->payment_type)) {
            'qris' => 'QRIS Instant',
            'bca_va' => 'BCA Virtual Account',
            'mandiri_va' => 'Mandiri Virtual Account',
            'bni_va' => 'BNI Virtual Account',
            'bri_va' => 'BRI Virtual Account',
            'permata_va' => 'Permata Virtual Account',
            'cimb_va' => 'CIMB Niaga Virtual Account',
            'bsi_va' => 'BSI Virtual Account',
            'other_va' => 'Bank Lainnya (VA)',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'dana' => 'DANA',
            'ovo' => 'OVO',
            'linkaja' => 'LinkAja',
            'alfamart' => 'Alfamart',
            'mayar_hosted' => 'Portal Mayar',
            default => strtoupper(str_replace('_', ' ', $this->payment_type)),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'Lunas / Sukses',
            self::STATUS_PENDING => 'Menunggu Pembayaran',
            self::STATUS_EXPIRED => 'Kadaluarsa',
            self::STATUS_FAILED => 'Gagal',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            self::STATUS_PENDING => 'bg-amber-100 text-amber-800 border-amber-300',
            self::STATUS_EXPIRED => 'bg-stone-100 text-stone-600 border-stone-300',
            self::STATUS_FAILED => 'bg-rose-100 text-rose-800 border-rose-300',
            self::STATUS_CANCELLED => 'bg-stone-100 text-stone-600 border-stone-300',
            default => 'bg-stone-100 text-stone-600 border-stone-300',
        };
    }

    /**
     * Generate unique human-readable invoice order number.
     */
    public static function generateOrderNumber(): string
    {
        $prefix = 'INV-TH-'.date('Ymd');
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        return $prefix.'-'.$random;
    }
}
