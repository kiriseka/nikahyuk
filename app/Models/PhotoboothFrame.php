<?php

namespace App\Models;

use Database\Factories\PhotoboothFrameFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'couple_id',
    'name',
    'frame_path',
    'aspect_ratio',
    'is_active',
    'order',
])]
class PhotoboothFrame extends Model
{
    /** @use HasFactory<PhotoboothFrameFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    /**
     * The couple that owns this frame.
     */
    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    /**
     * Public accessible URL for the twibbon frame PNG overlay.
     */
    public function getFrameUrlAttribute(): ?string
    {
        if (! $this->frame_path) {
            return null;
        }

        if (filter_var($this->frame_path, FILTER_VALIDATE_URL)) {
            return $this->frame_path;
        }

        return Storage::disk('public')->url($this->frame_path);
    }
}
