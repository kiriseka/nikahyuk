<?php

namespace App\Models;

use Database\Factories\LoveStoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'couple_id',
    'date_label',
    'title',
    'story',
    'photo_path',
    'order',
])]
class LoveStory extends Model
{
    /** @use HasFactory<LoveStoryFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

    /**
     * The couple that owns this love story milestone.
     */
    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    /**
     * Get public URL for the milestone photo.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        if (filter_var($this->photo_path, FILTER_VALIDATE_URL)) {
            return $this->photo_path;
        }

        return Storage::disk('public')->url($this->photo_path);
    }
}
