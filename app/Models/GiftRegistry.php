<?php

namespace App\Models;

use Database\Factories\GiftRegistryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'couple_id',
    'title',
    'description',
    'price_estimate',
    'product_url',
    'image_path',
    'is_cashless_crowdfunding',
    'target_amount',
    'current_amount',
    'claimed_by_guest_name',
    'claimed_by_guest_phone',
    'is_claimed',
    'order',
])]
class GiftRegistry extends Model
{
    /** @use HasFactory<GiftRegistryFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price_estimate' => 'integer',
            'is_cashless_crowdfunding' => 'boolean',
            'target_amount' => 'integer',
            'current_amount' => 'integer',
            'is_claimed' => 'boolean',
            'order' => 'integer',
        ];
    }

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    /**
     * Public image URL for the gift product.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (filter_var($this->image_path, FILTER_VALIDATE_URL)) {
            return $this->image_path;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    /**
     * Formatted price estimate in IDR.
     */
    public function getPriceEstimateFormattedAttribute(): ?string
    {
        if (! $this->price_estimate) {
            return null;
        }

        return 'Rp '.number_format($this->price_estimate, 0, ',', '.');
    }

    /**
     * Percentage progress for crowdfunding / honeymoon funds.
     */
    public function getFundingProgressPercentAttribute(): int
    {
        if (! $this->target_amount || $this->target_amount <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->current_amount / $this->target_amount) * 100));
    }
}
