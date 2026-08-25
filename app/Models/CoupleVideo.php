<?php

namespace App\Models;

use Database\Factories\CoupleVideoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['couple_id', 'title', 'url', 'platform', 'sort_order'])]
class CoupleVideo extends Model
{
    /** @use HasFactory<CoupleVideoFactory> */
    use HasFactory;

    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    /**
     * Auto-detect the video platform from the URL.
     */
    public function detectPlatform(): string
    {
        $url = strtolower($this->url);

        if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
            return 'youtube';
        }

        if (str_contains($url, 'vimeo.com')) {
            return 'vimeo';
        }

        if (str_contains($url, 'tiktok.com')) {
            return 'tiktok';
        }

        return 'other';
    }

    /**
     * Convert a user-pasted watch URL into a proper embed URL.
     */
    public function getEmbedUrlAttribute(): ?string
    {
        $url = $this->url;
        $platform = $this->platform ?? $this->detectPlatform();

        if ($platform === 'youtube') {
            return self::toYoutubeEmbed($url);
        }

        if ($platform === 'vimeo') {
            return self::toVimeoEmbed($url);
        }

        return $url;
    }

    /**
     * Get the YouTube video thumbnail URL.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        $platform = $this->platform ?? $this->detectPlatform();

        if ($platform !== 'youtube') {
            return null;
        }

        $id = self::extractYoutubeId($this->url);

        return $id ? "https://img.youtube.com/vi/{$id}/hqdefault.jpg" : null;
    }

    /**
     * Convert any YouTube URL variant to an embed URL.
     */
    public static function toYoutubeEmbed(string $url): ?string
    {
        $id = self::extractYoutubeId($url);

        return $id ? "https://www.youtube.com/embed/{$id}" : null;
    }

    /**
     * Extract YouTube video ID from various URL formats.
     */
    public static function extractYoutubeId(string $url): ?string
    {
        // youtu.be/ID
        if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }

        // youtube.com/watch?v=ID  or  youtube.com/shorts/ID  or  youtube.com/embed/ID
        if (preg_match('/(?:v=|\/embed\/|\/shorts\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    /**
     * Convert any Vimeo URL variant to an embed URL.
     */
    public static function toVimeoEmbed(string $url): ?string
    {
        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $url, $m)) {
            return "https://player.vimeo.com/video/{$m[1]}";
        }

        return null;
    }
}
