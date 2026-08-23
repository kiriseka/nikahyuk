<?php

namespace App\Models;

use Database\Factories\GiftAccountFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['couple_id', 'type', 'bank_name', 'account_number', 'account_name', 'phone_number', 'address', 'qr_code_path', 'sort_order'])]
class GiftAccount extends Model
{
    /** @use HasFactory<GiftAccountFactory> */
    use HasFactory;

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    /**
     * Determine if this gift is a bank transfer or e-wallet account.
     */
    public function isBankTransfer(): bool
    {
        return empty($this->type) || $this->type === 'bank_transfer';
    }

    /**
     * Determine if this gift is a QRIS payment image.
     */
    public function isQris(): bool
    {
        return $this->type === 'qris';
    }

    /**
     * Determine if this gift is a physical delivery address.
     */
    public function isAddress(): bool
    {
        return $this->type === 'address';
    }

    /**
     * Human-readable label for the gift type.
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'qris' => 'QRIS',
            'address' => 'Kado Fisik (Alamat)',
            default => 'Transfer Bank / E-Wallet',
        };
    }

    /**
     * Icon representation for the gift type.
     */
    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'qris' => '📱',
            'address' => '📦',
            default => '💳',
        };
    }

    /**
     * Get the public URL for the QR code / QRIS image, if any.
     */
    public function getQrCodeUrlAttribute(): ?string
    {
        if (! $this->qr_code_path) {
            return null;
        }

        return Storage::disk('public')->url($this->qr_code_path);
    }
}
