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
    'whatsapp_template',
    'music_url',
    'plan',
    'subscription_expires_at',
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
            'subscription_expires_at' => 'datetime',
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

    /**
     * Get default WhatsApp template text.
     */
    public static function getDefaultWhatsappTemplate(): string
    {
        return "Kepada Yth. {guest-name}\n\nAssalamualaikum Warahmatullahi Wabarakatuh / Salam Sejahtera,\n\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri dan memberikan doa restu pada acara pernikahan kami:\n\n💍 *{bride-name} & {groom-name}*\n🗓 *{date}*\n📍 *{venue}*\n\nUntuk informasi detail acara, denah lokasi, dan konfirmasi kehadiran (RSVP), silakan kunjungi link undangan digital berikut:\n{link}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir di hari bahagia kami.\n\nTerima kasih.\nWassalamualaikum Warahmatullahi Wabarakatuh";
    }

    /**
     * Render the WhatsApp message with placeholders substituted.
     */
    public function renderWhatsappMessage(?Guest $guest = null, ?string $template = null): string
    {
        $text = $template ?? ($this->whatsapp_template ?: self::getDefaultWhatsappTemplate());

        $guestName = $guest ? $guest->name : 'Bapak/Ibu/Saudara/i';
        $inviteUrl = $guest
            ? route('invite.show', ['couple' => $this->slug, 'to' => $guest->name])
            : route('invite.show', ['couple' => $this->slug]);

        $formattedDate = $this->wedding_date ? $this->wedding_date->translatedFormat('l, d F Y') : '-';
        $venue = $this->venue_name ?? $this->venue_address ?? '-';

        $replacements = [
            '{guest-name}' => $guestName,
            '{nama-tamu}' => $guestName,
            '{bride-name}' => $this->bride_name,
            '{groom-name}' => $this->groom_name,
            '{couple-name}' => "{$this->bride_name} & {$this->groom_name}",
            '{date}' => $formattedDate,
            '{tanggal}' => $formattedDate,
            '{venue}' => $venue,
            '{lokasi}' => $venue,
            '{link}' => $inviteUrl,
        ];

        return strtr($text, $replacements);
    }

    /**
     * Check if the couple subscription is expired.
     */
    public function isExpired(): bool
    {
        return $this->subscription_expires_at !== null && $this->subscription_expires_at->isPast();
    }

    /**
     * Check if the couple subscription & account is fully active.
     */
    public function isSubscriptionActive(): bool
    {
        return $this->is_active && ! $this->isExpired();
    }

    /**
     * Get the number of days remaining until subscription expiry.
     */
    public function daysRemaining(): ?int
    {
        if ($this->subscription_expires_at === null) {
            return null; // Lifetime / no expiry
        }

        if ($this->isExpired()) {
            return 0;
        }

        return (int) now()->diffInDays($this->subscription_expires_at, false);
    }
}
