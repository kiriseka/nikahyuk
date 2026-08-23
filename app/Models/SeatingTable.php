<?php

namespace App\Models;

use Database\Factories\SeatingTableFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'couple_id',
    'name',
    'capacity',
    'shape',
    'location_zone',
    'notes',
    'sort_order',
])]
class SeatingTable extends Model
{
    /** @use HasFactory<SeatingTableFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    /**
     * Number of occupied seats by assigned guests.
     */
    public function getOccupiedSeatsCountAttribute(): int
    {
        return (int) $this->guests()->sum('party_size');
    }

    /**
     * Number of remaining available seats.
     */
    public function getRemainingSeatsAttribute(): int
    {
        return max(0, $this->capacity - $this->occupied_seats_count);
    }

    /**
     * Check if the table has reached or exceeded full capacity.
     */
    public function getIsFullAttribute(): bool
    {
        return $this->occupied_seats_count >= $this->capacity;
    }
}
