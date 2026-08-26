<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'couple_id',
    'title',
    'description',
    'start_time',
    'end_time',
    'location',
    'address',
    'maps_url',
    'allowed_categories',
    'sort_order',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'allowed_categories' => 'array',
        ];
    }

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    /**
     * Check if this event is visible for the given guest.
     */
    public function isVisibleTo(?Guest $guest): bool
    {
        $allowed = $this->allowed_categories;

        // If no allowed_categories defined or contains 'all', it is public to everyone
        if (empty($allowed) || in_array('all', $allowed, true)) {
            return true;
        }

        // If viewing publicly without a specific guest token/context, hide restricted events
        if ($guest === null) {
            return false;
        }

        $guestCategory = $guest->category ?: 'regular';

        return in_array($guestCategory, $allowed, true);
    }

    /**
     * Get effective location string (event location with fallback to venue name).
     */
    public function getEffectiveLocationAttribute(): string
    {
        $loc = trim(($this->location ?? '').' '.($this->address ?? ''));

        if (! empty($loc)) {
            return $loc;
        }

        return trim(($this->couple->venue_name ?? '').' '.($this->couple->venue_address ?? ''));
    }

    /**
     * Get effective Google Maps URL.
     */
    public function getEffectiveMapsUrlAttribute(): ?string
    {
        if (! empty($this->maps_url)) {
            return $this->maps_url;
        }

        return $this->couple?->maps_url;
    }

    /**
     * Generate Google Calendar event URL.
     */
    public function getGoogleCalendarUrlAttribute(): string
    {
        $title = $this->title.($this->couple ? ' — '.$this->couple->full_name : '');
        $description = $this->description ?: ('Undangan Pernikahan '.$this->couple?->full_name);
        $location = $this->effective_location;

        $start = $this->start_time ? $this->start_time->copy()->setTimezone('UTC')->format('Ymd\THis\Z') : now()->format('Ymd\THis\Z');
        $end = $this->end_time
            ? $this->end_time->copy()->setTimezone('UTC')->format('Ymd\THis\Z')
            : ($this->start_time ? $this->start_time->copy()->addHours(2)->setTimezone('UTC')->format('Ymd\THis\Z') : now()->addHours(2)->format('Ymd\THis\Z'));

        $params = [
            'action' => 'TEMPLATE',
            'text' => $title,
            'dates' => "{$start}/{$end}",
            'details' => $description,
            'location' => $location,
        ];

        return 'https://calendar.google.com/calendar/render?'.http_build_query($params);
    }

    /**
     * Generate Yahoo Calendar event URL.
     */
    public function getYahooCalendarUrlAttribute(): string
    {
        $title = $this->title.($this->couple ? ' — '.$this->couple->full_name : '');
        $description = $this->description ?: ('Undangan Pernikahan '.$this->couple?->full_name);
        $location = $this->effective_location;

        $start = $this->start_time ? $this->start_time->copy()->setTimezone('UTC')->format('Ymd\THis\Z') : now()->format('Ymd\THis\Z');
        $dur = $this->end_time && $this->start_time
            ? str_pad((string) $this->start_time->diffInHours($this->end_time), 2, '0', STR_PAD_LEFT).str_pad((string) ($this->start_time->diffInMinutes($this->end_time) % 60), 2, '0', STR_PAD_LEFT)
            : '0200';

        $params = [
            'v' => 60,
            'view' => 'd',
            'type' => '20',
            'title' => $title,
            'st' => $start,
            'dur' => $dur,
            'desc' => $description,
            'in_loc' => $location,
        ];

        return 'https://calendar.yahoo.com/?'.http_build_query($params);
    }

    /**
     * Generate Microsoft Outlook web calendar URL.
     */
    public function getOutlookCalendarUrlAttribute(): string
    {
        $title = $this->title.($this->couple ? ' — '.$this->couple->full_name : '');
        $description = $this->description ?: ('Undangan Pernikahan '.$this->couple?->full_name);
        $location = $this->effective_location;

        $start = $this->start_time ? $this->start_time->toIso8601String() : now()->toIso8601String();
        $end = $this->end_time
            ? $this->end_time->toIso8601String()
            : ($this->start_time ? $this->start_time->copy()->addHours(2)->toIso8601String() : now()->addHours(2)->toIso8601String());

        $params = [
            'path' => '/calendar/action/compose',
            'rru' => 'addevent',
            'subject' => $title,
            'body' => $description,
            'location' => $location,
            'startdt' => $start,
            'enddt' => $end,
        ];

        return 'https://outlook.live.com/calendar/0/action/compose?'.http_build_query($params);
    }

    /**
     * Generate RFC 5545 VEVENT string for .ics file.
     */
    public function toIcsEventString(): string
    {
        $uid = 'event-'.$this->id.'-'.md5((string) $this->created_at).'@temanhidup.com';
        $stamp = gmdate('Ymd\THis\Z');
        $start = $this->start_time ? $this->start_time->copy()->setTimezone('UTC')->format('Ymd\THis\Z') : gmdate('Ymd\THis\Z');
        $end = $this->end_time
            ? $this->end_time->copy()->setTimezone('UTC')->format('Ymd\THis\Z')
            : ($this->start_time ? $this->start_time->copy()->addHours(2)->setTimezone('UTC')->format('Ymd\THis\Z') : gmdate('Ymd\THis\Z', strtotime('+2 hours')));

        $summary = self::escapeIcsText($this->title.($this->couple ? ' — '.$this->couple->full_name : ''));
        $description = self::escapeIcsText($this->description ?: ('Undangan Pernikahan '.$this->couple?->full_name));
        $location = self::escapeIcsText($this->effective_location);

        return implode("\r\n", [
            'BEGIN:VEVENT',
            'UID:'.$uid,
            'DTSTAMP:'.$stamp,
            'DTSTART:'.$start,
            'DTEND:'.$end,
            'SUMMARY:'.$summary,
            'DESCRIPTION:'.$description,
            'LOCATION:'.$location,
            'STATUS:CONFIRMED',
            'END:VEVENT',
        ]);
    }

    /**
     * Escape characters for RFC 5545 format.
     */
    public static function escapeIcsText(string $text): string
    {
        $text = str_replace('\\', '\\\\', $text);
        $text = str_replace(';', '\;', $text);
        $text = str_replace(',', '\,', $text);

        return str_replace(["\r\n", "\n", "\r"], '\n', $text);
    }
}
