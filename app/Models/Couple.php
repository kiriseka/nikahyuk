<?php

namespace App\Models;

use Database\Factories\CoupleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'template_id',
    'slug',
    'bride_name',
    'groom_name',
    'wedding_date',
    'venue_name',
    'venue_address',
    'venue_lat',
    'venue_lng',
    'story',
    'music_url',
    'plan',
    'is_active',
])]
class Couple extends Model
{
    /** @use HasFactory<CoupleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'wedding_date' => 'date',
            'is_active' => 'boolean',
            'venue_lat' => 'float',
            'venue_lng' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function theme(): HasOne
    {
        return $this->hasOne(CoupleTheme::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class)->orderBy('sort_order')->orderBy('start_time');
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function guestbookMessages(): HasMany
    {
        return $this->hasMany(GuestbookMessage::class)->where('is_approved', true)->latest();
    }

    public function galleryPhotos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('sort_order');
    }

    public function giftAccounts(): HasMany
    {
        return $this->hasMany(GiftAccount::class)->orderBy('sort_order');
    }

    /**
     * Get the active template slug, defaulting to 'elegant'.
     */
    public function getTemplateSluq(): string
    {
        return $this->template?->slug ?? 'elegant';
    }

    /**
     * Get the full name label for the couple.
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->bride_name} & {$this->groom_name}";
    }

    /**
     * Get the invitation URL for this couple.
     */
    public function getInvitationUrlAttribute(): string
    {
        return route('invite.show', ['couple' => $this->slug]);
    }
}
