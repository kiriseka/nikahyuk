<?php

namespace App\Models;

use Database\Factories\TemplateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'preview_image_path', 'tier', 'is_active'])]
class Template extends Model
{
    /** @use HasFactory<TemplateFactory> */
    use HasFactory;

    public const TIERS = ['free', 'bronze', 'silver', 'gold'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function isFree(): bool
    {
        return ($this->tier ?? 'free') === 'free';
    }

    public function isBronze(): bool
    {
        return $this->tier === 'bronze';
    }

    public function isSilver(): bool
    {
        return $this->tier === 'silver';
    }

    public function isGold(): bool
    {
        return $this->tier === 'gold';
    }

    public function getTierLabelAttribute(): string
    {
        return match ($this->tier) {
            'bronze' => 'Bronze Tier',
            'silver' => 'Silver Tier',
            'gold' => 'Gold VIP',
            default => 'Free Standard',
        };
    }

    public function getTierBadgeClassAttribute(): string
    {
        return match ($this->tier) {
            'bronze' => 'bg-amber-100 text-amber-900 border-amber-300',
            'silver' => 'bg-slate-100 text-slate-900 border-slate-300',
            'gold' => 'bg-yellow-100 text-yellow-900 border-yellow-400 font-bold',
            default => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function couples(): HasMany
    {
        return $this->hasMany(Couple::class);
    }
}
