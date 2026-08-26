<?php

namespace App\Models;

use Database\Factories\GuestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'couple_id',
    'name',
    'phone',
    'unique_token',
    'rsvp_status',
    'party_size',
    'dietary_notes',
    'category',
    'table_number',
    'seating_table_id',
    'custom_greeting',
    'whatsapp_sent_at',
    'whatsapp_send_status',
    'whatsapp_sent_count',
    'responded_at',
    'checkin_status',
    'checked_in_at',
    'checked_in_by',
    'actual_pax',
    'souvenir_claimed',
    'souvenir_claimed_at',
    'physical_gift_received',
    'physical_gift_note',
])]
class Guest extends Model
{
    /** @use HasFactory<GuestFactory> */
    use HasFactory;

    public const CATEGORIES = [
        'regular' => 'Reguler',
        'vip' => 'VIP',
        'family' => 'Keluarga',
        'close_friends' => 'Sahabat',
    ];

    public const WHATSAPP_STATUSES = [
        'unsent' => 'Belum Dikirim',
        'sent' => 'Terkirim',
        'skipped' => 'Dilewati',
        'failed' => 'Gagal',
    ];

    protected function casts(): array
    {
        return [
            'whatsapp_sent_at' => 'datetime',
            'whatsapp_sent_count' => 'integer',
            'responded_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'souvenir_claimed_at' => 'datetime',
            'actual_pax' => 'integer',
            'souvenir_claimed' => 'boolean',
            'physical_gift_received' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Guest $guest) {
            if (empty($guest->unique_token)) {
                $guest->unique_token = Str::random(32);
            }
            if (empty($guest->category)) {
                $guest->category = 'regular';
            }
        });
    }

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    public function seatingTable(): BelongsTo
    {
        return $this->belongsTo(SeatingTable::class, 'seating_table_id');
    }

    /**
     * Determine if guest is VIP.
     */
    public function isVip(): bool
    {
        return $this->category === 'vip';
    }

    /**
     * Determine if guest is Family.
     */
    public function isFamily(): bool
    {
        return $this->category === 'family';
    }

    /**
     * Determine if guest is Close Friends / Sahabat.
     */
    public function isCloseFriend(): bool
    {
        return $this->category === 'close_friends';
    }

    /**
     * Get human-readable category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category ?? 'Reguler');
    }

    /**
     * Get category badge Tailwind classes.
     */
    public function getCategoryBadgeClassAttribute(): string
    {
        return match ($this->category) {
            'vip' => 'bg-amber-100 text-amber-800 border-amber-200',
            'family' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'close_friends' => 'bg-sky-100 text-sky-800 border-sky-200',
            default => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }

    /**
     * Get the formatted WhatsApp message text for this guest.
     */
    public function getWhatsappMessageAttribute(): string
    {
        return $this->couple->renderWhatsappMessage($this);
    }

    /**
     * Generate a WhatsApp-ready invitation link for this guest.
     */
    public function getWhatsappLinkAttribute(): string
    {
        $message = urlencode($this->whatsapp_message);
        $phone = preg_replace('/[^0-9]/', '', (string) $this->phone);

        // Convert leading 0 to 62 if Indonesian number format
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        if (! empty($phone)) {
            return "https://wa.me/{$phone}?text={$message}";
        }

        return "https://api.whatsapp.com/send?text={$message}";
    }

    public function isCheckedIn(): bool
    {
        return $this->checkin_status === 'checked_in';
    }

    public function getCheckinBadgeClassAttribute(): string
    {
        if ($this->isCheckedIn()) {
            return 'bg-emerald-100 text-emerald-800 border-emerald-300';
        }

        return 'bg-stone-100 text-stone-600 border-stone-200';
    }

    public function getQrCodeDataAttribute(): string
    {
        return "TEMANHIDUP:CHECKIN:{$this->couple->slug}:{$this->unique_token}";
    }

    /**
     * Check if WhatsApp message has been marked as sent.
     */
    public function isWhatsappSent(): bool
    {
        return $this->whatsapp_send_status === 'sent' || $this->whatsapp_sent_at !== null;
    }

    /**
     * Mark this guest's invitation as sent via WhatsApp.
     */
    public function markWhatsappSent(): void
    {
        $this->update([
            'whatsapp_sent_at' => now(),
            'whatsapp_send_status' => 'sent',
            'whatsapp_sent_count' => ($this->whatsapp_sent_count ?? 0) + 1,
        ]);
    }

    /**
     * Reset this guest's WhatsApp status to unsent.
     */
    public function markWhatsappUnsent(): void
    {
        $this->update([
            'whatsapp_sent_at' => null,
            'whatsapp_send_status' => 'unsent',
        ]);
    }

    /**
     * Get WhatsApp status label.
     */
    public function getWhatsappStatusLabelAttribute(): string
    {
        return self::WHATSAPP_STATUSES[$this->whatsapp_send_status] ?? 'Belum Dikirim';
    }

    /**
     * Get WhatsApp status badge Tailwind classes.
     */
    public function getWhatsappStatusBadgeClassAttribute(): string
    {
        return match ($this->whatsapp_send_status) {
            'sent' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'skipped' => 'bg-amber-100 text-amber-800 border-amber-300',
            'failed' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-stone-100 text-stone-600 border-stone-200',
        };
    }

    /**
     * Formatted sent timestamp.
     */
    public function getWhatsappSentFormattedAttribute(): ?string
    {
        return $this->whatsapp_sent_at?->translatedFormat('d M Y, H:i');
    }
}
