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
     * Generate a WhatsApp-ready invitation link for this guest.
     */
    public function getWhatsappLinkAttribute(): string
    {
        $url = route('invite.show', ['couple' => $this->couple->slug, 'to' => $this->name]);
        $message = urlencode("Hai {$this->name}, kami mengundang Anda ke pernikahan kami 💍\n{$url}");

        return "https://wa.me/{$this->phone}?text={$message}";
    }
}
