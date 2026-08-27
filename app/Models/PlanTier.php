<?php

namespace App\Models;

use Database\Factories\PlanTierFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'code',
    'name',
    'price',
    'max_guests',
    'max_gallery_photos',
    'max_events',
    'max_gift_accounts',
    'max_love_stories',
    'can_remove_watermark',
    'can_custom_music',
    'can_calendar_sync',
    'can_guest_segmentation',
    'can_whatsapp_blaster',
    'max_whatsapp_blast_batch',
    'can_qr_checkin',
    'can_photobooth',
    'max_photobooth_frames',
    'max_photobooth_photos',
    'can_seating_chart',
    'max_seating_tables',
    'can_gift_registry',
    'max_gift_registries',
    'can_budget_planner',
    'max_budget_expenses',
    'can_bulk_download_album',
    'max_bulk_download_photos',
    'can_video',
    'max_videos',
    'can_visual_builder',
    'allowed_template_tiers',
    'badge_color',
    'description',
    'is_active',
    'sort_order',
])]
class PlanTier extends Model
{
    /** @use HasFactory<PlanTierFactory> */
    use HasFactory;

    public const CODE_FREE = 'free';

    public const CODE_BRONZE = 'bronze';

    public const CODE_SILVER = 'silver';

    public const CODE_GOLD = 'gold';

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'max_guests' => 'integer',
            'max_gallery_photos' => 'integer',
            'max_events' => 'integer',
            'max_gift_accounts' => 'integer',
            'max_love_stories' => 'integer',
            'can_remove_watermark' => 'boolean',
            'can_custom_music' => 'boolean',
            'can_calendar_sync' => 'boolean',
            'can_guest_segmentation' => 'boolean',
            'can_whatsapp_blaster' => 'boolean',
            'max_whatsapp_blast_batch' => 'integer',
            'can_qr_checkin' => 'boolean',
            'can_photobooth' => 'boolean',
            'max_photobooth_frames' => 'integer',
            'max_photobooth_photos' => 'integer',
            'can_seating_chart' => 'boolean',
            'max_seating_tables' => 'integer',
            'can_gift_registry' => 'boolean',
            'max_gift_registries' => 'integer',
            'can_budget_planner' => 'boolean',
            'max_budget_expenses' => 'integer',
            'can_bulk_download_album' => 'boolean',
            'max_bulk_download_photos' => 'integer',
            'can_video' => 'boolean',
            'max_videos' => 'integer',
            'can_visual_builder' => 'boolean',
            'allowed_template_tiers' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Formatted IDR price string (e.g. "Rp 25.000" or "Gratis").
     */
    public function getPriceFormattedAttribute(): string
    {
        if ($this->price === 0) {
            return 'Gratis';
        }

        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    /**
     * Get numeric hierarchy rank for tier comparison (1: Free, 2: Bronze, 3: Silver, 4: Gold).
     */
    public function rank(): int
    {
        $code = strtolower($this->code ?? self::CODE_FREE);

        return match ($code) {
            self::CODE_BRONZE => 2,
            self::CODE_SILVER => 3,
            self::CODE_GOLD, 'premium' => 4,
            default => 1,
        };
    }

    /**
     * Check if this tier is the highest flagship tier.
     */
    public function isHighestTier(): bool
    {
        return $this->rank() >= 4;
    }

    /**
     * Check if this tier is strictly higher than another tier.
     */
    public function isHigherThan(PlanTier|string $other): bool
    {
        $otherTier = is_string($other) ? static::getFor($other) : $other;

        return $this->rank() > $otherTier->rank();
    }

    /**
     * Retrieve a tier configuration by its code with memory-safe fallback.
     */
    public static function getFor(string $code): self
    {
        $code = strtolower($code);
        if ($code === 'premium') {
            $code = self::CODE_GOLD;
        }

        try {
            $tier = static::where('code', $code)->first();
            if ($tier) {
                return $tier;
            }
        } catch (\Throwable) {
            // Fallback before migration or during tests
        }

        return static::getDefault($code);
    }

    /**
     * Get default tier specifications.
     */
    public static function getDefault(string $code): self
    {
        $defaults = static::defaultDefinitions();
        $attributes = $defaults[$code] ?? $defaults[self::CODE_FREE];

        return new static($attributes);
    }

    /**
     * Default tier configurations matrix.
     */
    public static function defaultDefinitions(): array
    {
        return [
            self::CODE_FREE => [
                'code' => self::CODE_FREE,
                'name' => 'Free / Trial',
                'price' => 0,
                'max_guests' => 20,
                'max_gallery_photos' => 4,
                'max_events' => 2,
                'max_gift_accounts' => 1,
                'max_love_stories' => 1,
                'can_remove_watermark' => false,
                'can_custom_music' => false,
                'can_calendar_sync' => false,
                'can_guest_segmentation' => false,
                'can_whatsapp_blaster' => false,
                'max_whatsapp_blast_batch' => 0,
                'can_qr_checkin' => false,
                'can_photobooth' => false,
                'max_photobooth_frames' => 0,
                'max_photobooth_photos' => 0,
                'can_seating_chart' => false,
                'max_seating_tables' => 0,
                'can_gift_registry' => false,
                'max_gift_registries' => 0,
                'can_budget_planner' => false,
                'max_budget_expenses' => 0,
                'can_bulk_download_album' => false,
                'max_bulk_download_photos' => 0,
                'can_video' => false,
                'max_videos' => 0,
                'can_visual_builder' => true,
                'allowed_template_tiers' => ['free'],
                'badge_color' => 'stone',
                'description' => 'Paket uji coba fitur dasar nikah online dengan kuota tamu 20 orang.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            self::CODE_BRONZE => [
                'code' => self::CODE_BRONZE,
                'name' => 'Bronze / Hemat',
                'price' => 25000,
                'max_guests' => 100,
                'max_gallery_photos' => 8,
                'max_events' => 3,
                'max_gift_accounts' => 2,
                'max_love_stories' => 3,
                'can_remove_watermark' => false,
                'can_custom_music' => false,
                'can_calendar_sync' => true,
                'can_guest_segmentation' => false,
                'can_whatsapp_blaster' => false,
                'max_whatsapp_blast_batch' => 0,
                'can_qr_checkin' => false,
                'can_photobooth' => false,
                'max_photobooth_frames' => 0,
                'max_photobooth_photos' => 0,
                'can_seating_chart' => false,
                'max_seating_tables' => 0,
                'can_gift_registry' => false,
                'max_gift_registries' => 0,
                'can_budget_planner' => true,
                'max_budget_expenses' => 10,
                'can_bulk_download_album' => false,
                'max_bulk_download_photos' => 0,
                'can_video' => false,
                'max_videos' => 0,
                'can_visual_builder' => true,
                'allowed_template_tiers' => ['free', 'bronze'],
                'badge_color' => 'amber',
                'description' => 'Solusi hemat untuk pernikahan intim dengan kuota hingga 100 tamu & Calendar Sync.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            self::CODE_SILVER => [
                'code' => self::CODE_SILVER,
                'name' => 'Silver / Pro',
                'price' => 99000,
                'max_guests' => 350,
                'max_gallery_photos' => 20,
                'max_events' => 5,
                'max_gift_accounts' => 4,
                'max_love_stories' => 6,
                'can_remove_watermark' => false,
                'can_custom_music' => true,
                'can_calendar_sync' => true,
                'can_guest_segmentation' => true,
                'can_whatsapp_blaster' => true,
                'max_whatsapp_blast_batch' => 50,
                'can_qr_checkin' => true,
                'can_photobooth' => true,
                'max_photobooth_frames' => 3,
                'max_photobooth_photos' => 150,
                'can_seating_chart' => true,
                'max_seating_tables' => 15,
                'can_gift_registry' => true,
                'max_gift_registries' => 10,
                'can_budget_planner' => true,
                'max_budget_expenses' => 40,
                'can_bulk_download_album' => true,
                'max_bulk_download_photos' => 50,
                'can_video' => true,
                'max_videos' => 1,
                'can_visual_builder' => true,
                'allowed_template_tiers' => ['free', 'bronze', 'silver'],
                'badge_color' => 'slate',
                'description' => 'Paling populer! Kuota 350 tamu, custom musik MP3, segmentasi VIP/Meja, & QR Scanner Hari-H.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            self::CODE_GOLD => [
                'code' => self::CODE_GOLD,
                'name' => 'Gold / VIP',
                'price' => 199000,
                'max_guests' => null, // unlimited
                'max_gallery_photos' => null, // unlimited
                'max_events' => null, // unlimited
                'max_gift_accounts' => null, // unlimited
                'max_love_stories' => null, // unlimited
                'can_remove_watermark' => true, // White-label!
                'can_custom_music' => true,
                'can_calendar_sync' => true,
                'can_guest_segmentation' => true,
                'can_whatsapp_blaster' => true,
                'max_whatsapp_blast_batch' => null, // unlimited
                'can_qr_checkin' => true,
                'can_photobooth' => true,
                'max_photobooth_frames' => null, // unlimited
                'max_photobooth_photos' => null, // unlimited
                'can_seating_chart' => true,
                'max_seating_tables' => null, // unlimited
                'can_gift_registry' => true,
                'max_gift_registries' => null, // unlimited
                'can_budget_planner' => true,
                'max_budget_expenses' => null, // unlimited
                'can_bulk_download_album' => true,
                'max_bulk_download_photos' => null, // unlimited
                'can_video' => true,
                'max_videos' => 3,
                'can_visual_builder' => true,
                'allowed_template_tiers' => ['free', 'bronze', 'silver', 'gold'],
                'badge_color' => 'yellow',
                'description' => 'Eksklusif tanpa batas. Akses seluruh tema adat beranimasi 3D, QR Scanner & bebas hapus watermark TemanHidup.',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];
    }
}
