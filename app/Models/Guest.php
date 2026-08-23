<?php

namespace App\Models;

use Database\Factories\GuestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['couple_id', 'name', 'phone', 'unique_token', 'rsvp_status', 'party_size', 'dietary_notes', 'responded_at'])]
class Guest extends Model
{
    /** @use HasFactory<GuestFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'responded_at' => 'datetime',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Guest $guest) {
            if (empty($guest->unique_token)) {
                $guest->unique_token = Str::random(32);
            }
        });
    }

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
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
}
