<?php

namespace App\Models;

use Database\Factories\CoupleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id',
    'template_id',
    'slug',
    'cover_title',
    'greeting_badge',
    'bride_name',
    'bride_nickname',
    'bride_parents',
    'bride_instagram',
    'bride_photo',
    'groom_name',
    'groom_nickname',
    'groom_parents',
    'groom_instagram',
    'groom_photo',
    'couple_photo',
    'wedding_date',
    'wedding_time',
    'timezone',
    'venue_name',
    'venue_address',
    'venue_maps_url',
    'venue_lat',
    'venue_lng',
    'story',
    'story_mode',
    'quote_arabic',
    'quote_content',
    'quote_source',
    'sections_config',
    'whatsapp_template',
    'reception_pin',
    'total_souvenirs_stocked',
    'enable_souvenir_tracking',
    'enable_physical_gift_tracking',
    'music_url',
    'music_file',
    'music_track_id',
    'plan',
    'subscription_expires_at',
    'show_watermark',
    'is_active',
    'is_onboarded',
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
            'show_watermark' => 'boolean',
            'is_active' => 'boolean',
            'is_onboarded' => 'boolean',
            'venue_lat' => 'float',
            'venue_lng' => 'float',
            'sections_config' => 'array',
            'total_souvenirs_stocked' => 'integer',
            'enable_souvenir_tracking' => 'boolean',
            'enable_physical_gift_tracking' => 'boolean',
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

    public function musicTrack(): BelongsTo
    {
        return $this->belongsTo(MusicTrack::class);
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

    public function allGuestbookMessages(): HasMany
    {
        return $this->hasMany(GuestbookMessage::class);
    }

    public function galleryPhotos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('sort_order');
    }

    public function giftAccounts(): HasMany
    {
        return $this->hasMany(GiftAccount::class)->orderBy('sort_order');
    }

    public function loveStories(): HasMany
    {
        return $this->hasMany(LoveStory::class)->orderBy('order')->orderBy('id');
    }

    public function coupleVideos(): HasMany
    {
        return $this->hasMany(CoupleVideo::class)->orderBy('sort_order')->orderBy('id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->latest();
    }

    public function photoboothFrames(): HasMany
    {
        return $this->hasMany(PhotoboothFrame::class)->orderBy('order')->orderBy('id');
    }

    public function photoboothPhotos(): HasMany
    {
        return $this->hasMany(PhotoboothPhoto::class)->latest();
    }

    public function seatingTables(): HasMany
    {
        return $this->hasMany(SeatingTable::class)->orderBy('sort_order')->orderBy('id');
    }

    public function giftRegistries(): HasMany
    {
        return $this->hasMany(GiftRegistry::class)->orderBy('order')->orderBy('id');
    }

    public function budgetCategories(): HasMany
    {
        return $this->hasMany(BudgetCategory::class)->orderBy('sort_order')->orderBy('id');
    }

    public function budgetExpenses(): HasMany
    {
        return $this->hasMany(BudgetExpense::class)->latest();
    }

    /**
     * Default modular section configuration.
     *
     * @return array<string, array{allowed: bool, enabled: bool, title: string, subtitle: string, content: string}>
     */
    public static function defaultSections(): array
    {
        return [
            'profile' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Mempelai yang Berbahagia',
                'subtitle' => 'Pasangan Mempelai',
                'content' => 'Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Dengan memohon rahmat dan ridho-Nya, kami mengumumkan pernikahan kami:',
            ],
            'quote' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Ayat & Kutipan Suci',
                'subtitle' => 'Untaian Doa & Firman',
                'content' => '',
            ],
            'story' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Cerita Cinta',
                'subtitle' => 'Kisah Perjalanan Kami',
                'content' => '',
            ],
            'countdown' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Hitung Mundur',
                'subtitle' => 'Menuju Hari Bahagia',
                'content' => '',
            ],
            'events' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Rangkaian Acara',
                'subtitle' => 'Jadwal & Agenda',
                'content' => '',
            ],
            'location' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Peta & Lokasi',
                'subtitle' => 'Petunjuk Arah Gedung',
                'content' => '',
            ],
            'gallery' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Galeri Foto',
                'subtitle' => 'Momen Bahagia Kami',
                'content' => '',
            ],
            'video' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Video Pernikahan',
                'subtitle' => 'Koleksi Video Spesial',
                'content' => '',
            ],
            'gift' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Tanda Kasih',
                'subtitle' => 'Amplop Digital & Kado',
                'content' => '',
            ],
            'rsvp' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Konfirmasi Kehadiran',
                'subtitle' => 'Mohon Konfirmasi Kehadiran',
                'content' => '',
            ],
            'guestbook' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Buku Tamu',
                'subtitle' => 'Untaian Doa & Ucapan Restu',
                'content' => '',
            ],
            'footer' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Kami Yang Berbahagia,',
                'subtitle' => 'Ungkapan Terima Kasih',
                'content' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kami.',
            ],
            'music' => [
                'allowed' => true,
                'enabled' => true,
                'title' => 'Musik Latar',
                'subtitle' => 'Lagu Pengiring',
                'content' => '',
            ],
        ];
    }

    /**
     * Get the ordered list of section keys for template rendering.
     *
     * @return array<int, string>
     */
    public function getOrderedSections(): array
    {
        $defaultOrder = [
            'quote',
            'profile',
            'countdown',
            'events',
            'location',
            'story',
            'gallery',
            'video',
            'gift',
            'rsvp',
            'guestbook',
            'footer',
        ];

        $config = $this->sections_config;
        if (! empty($config['_order']) && is_array($config['_order'])) {
            $savedOrder = array_values(array_intersect($config['_order'], $defaultOrder));
            $missing = array_diff($defaultOrder, $savedOrder);

            return array_values(array_merge($savedOrder, $missing));
        }

        return $defaultOrder;
    }

    /**
     * Determine if Admin has allowed this section for the couple.
     */
    public function isSectionAllowed(string $sectionKey): bool
    {
        $config = $this->sections_config ?? self::defaultSections();

        return (bool) ($config[$sectionKey]['allowed'] ?? true);
    }

    /**
     * Determine if a specific modular section is both allowed by Admin and enabled.
     */
    public function hasSection(string $sectionKey): bool
    {
        $config = $this->sections_config ?? self::defaultSections();
        $allowed = (bool) ($config[$sectionKey]['allowed'] ?? true);
        $enabled = (bool) ($config[$sectionKey]['enabled'] ?? true);

        return $allowed && $enabled;
    }

    /**
     * Get the customized section title or default.
     */
    public function getSectionTitle(string $sectionKey, string $default = ''): string
    {
        $config = $this->sections_config ?? self::defaultSections();

        return ! empty($config[$sectionKey]['title']) ? $config[$sectionKey]['title'] : $default;
    }

    /**
     * Get the customized section subtitle or default.
     */
    public function getSectionSubtitle(string $sectionKey, string $default = ''): string
    {
        $config = $this->sections_config ?? self::defaultSections();

        return ! empty($config[$sectionKey]['subtitle']) ? $config[$sectionKey]['subtitle'] : $default;
    }

    /**
     * Get the customized section content/description or default.
     */
    public function getSectionContent(string $sectionKey, string $default = ''): string
    {
        $config = $this->sections_config ?? self::defaultSections();

        return ! empty($config[$sectionKey]['content']) ? $config[$sectionKey]['content'] : $default;
    }

    /**
     * Get the active template slug, defaulting to 'elegant'.
     */
    public function getTemplateSlug(): string
    {
        return $this->template?->slug ?? 'elegant';
    }

    /**
     * Backward-compatible alias for getTemplateSlug.
     */
    public function getTemplateSluq(): string
    {
        return $this->getTemplateSlug();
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

    public const GUEST_CATEGORIES = [
        'regular' => 'Tamu Reguler',
        'vip' => 'Tamu VIP',
        'family' => 'Keluarga Besar',
        'close_friends' => 'Sahabat Dekat',
    ];

    /**
     * Get list of events accessible/visible to the given guest.
     *
     * @return Collection<int, Event>
     */
    public function getEventsForGuest(?Guest $guest = null): Collection
    {
        return $this->events->filter(function (Event $event) use ($guest) {
            return $event->isVisibleTo($guest);
        })->values();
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
    public function renderWhatsappMessage(?Guest $guest = null, ?string $template = null, ?string $customGuestName = null): string
    {
        $text = $template ?? ($this->whatsapp_template ?: self::getDefaultWhatsappTemplate());

        $guestName = $guest ? $guest->name : ($customGuestName ?: 'Bapak/Ibu/Saudara/i');
        $params = ['couple' => $this->slug];
        if ($guest) {
            $params['t'] = $guest->unique_token;
            $params['to'] = $guest->name;
        } elseif ($customGuestName) {
            $params['to'] = $customGuestName;
        }
        $inviteUrl = ($guest || $customGuestName)
            ? route('invite.show', $params)
            : route('invite.show', ['couple' => $this->slug]);

        $formattedDate = $this->wedding_date ? $this->wedding_date->translatedFormat('l, d F Y') : '-';
        $venue = $this->venue_name ?? $this->venue_address ?? '-';
        $categoryLabel = $guest ? $guest->category_label : 'Tamu Reguler';
        $tableNumber = $guest && $guest->table_number ? $guest->table_number : '-';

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
            '{category}' => $categoryLabel,
            '{kategori}' => $categoryLabel,
            '{table}' => $tableNumber,
            '{table-number}' => $tableNumber,
            '{meja}' => $tableNumber,
            '{nomor-meja}' => $tableNumber,
        ];

        return strtr($text, $replacements);
    }

    /**
     * Get the isolated WAHA WhatsApp session name for this couple.
     */
    public function getWahaSessionNameAttribute(): string
    {
        return 'temanhidup_couple_'.$this->id;
    }

    /**
     * Get the resolved Google Maps directions or search URL.
     */
    public function getMapsUrlAttribute(): ?string
    {
        if (! empty($this->venue_maps_url)) {
            return $this->venue_maps_url;
        }

        if ($this->venue_lat && $this->venue_lng) {
            return "https://www.google.com/maps/dir/?api=1&destination={$this->venue_lat},{$this->venue_lng}";
        }

        if ($this->venue_name || $this->venue_address) {
            $query = trim(($this->venue_name ?? '').' '.($this->venue_address ?? ''));

            return 'https://www.google.com/maps/search/?api=1&query='.urlencode($query);
        }

        return null;
    }

    /**
     * Parse and extract latitude and longitude from a Google Maps URL if present.
     *
     * @return array{lat: ?float, lng: ?float}
     */
    public static function extractCoordinatesFromMapsUrl(?string $url): array
    {
        if (empty($url)) {
            return ['lat' => null, 'lng' => null];
        }

        // Pattern 1: @-6.2088,106.8456
        if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $matches)) {
            return ['lat' => (float) $matches[1], 'lng' => (float) $matches[2]];
        }

        // Pattern 2: q=-6.2088,106.8456 or ll=-6.2088,106.8456 or destination=-6.2088,106.8456
        if (preg_match('/(?:q|ll|destination|place|loc|near)=(-?\d+\.\d+)[,\s]+(-?\d+\.\d+)/i', $url, $matches)) {
            return ['lat' => (float) $matches[1], 'lng' => (float) $matches[2]];
        }

        // Pattern 3: raw coordinates pasted e.g. "-6.2088, 106.8456"
        if (preg_match('/^(-?\d+\.\d+)[,\s]+(-?\d+\.\d+)$/', trim($url), $matches)) {
            return ['lat' => (float) $matches[1], 'lng' => (float) $matches[2]];
        }

        return ['lat' => null, 'lng' => null];
    }

    /**
     * Get the resolved cover subtitle / event label.
     */
    public function getCoverTitleTextAttribute(): string
    {
        return ! empty($this->cover_title) ? $this->cover_title : 'The Wedding Of';
    }

    /**
     * Get the resolved hero / greeting badge.
     */
    public function getGreetingBadgeTextAttribute(): string
    {
        return ! empty($this->greeting_badge) ? $this->greeting_badge : 'The Wedding Of';
    }

    /**
     * Determine if custom quote data has been configured for this couple.
     */
    public function hasCustomQuote(): bool
    {
        return ! empty($this->quote_arabic) || ! empty($this->quote_content) || ! empty($this->quote_source);
    }

    /**
     * Get the resolved Arabic or original scripture text for the quote.
     */
    public function getQuoteArabicTextAttribute(): ?string
    {
        // 1. If explicit Arabic / scripture text is provided, use it.
        if (! empty($this->quote_arabic)) {
            return $this->quote_arabic;
        }

        // 2. If the couple has configured a custom quote (e.g. Christian, Catholic, Universal, or custom poem),
        // but left the original/Arabic text empty, do NOT fall back to the default Islamic verse.
        if ($this->hasCustomQuote()) {
            return null;
        }

        // 3. Brand new / unconfigured couple fallback (Default Ar-Rum: 21)
        return 'وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً ۚ إِنَّ فِي ذَٰلِكَ لَآيَاتٍ لِّقَوْمٍ يَتَفَكَّرُونَ';
    }

    /**
     * Get the resolved quote translation / content.
     */
    public function getQuoteContentTextAttribute(): string
    {
        if (! empty($this->quote_content)) {
            return $this->quote_content;
        }

        if (! empty($this->quote_arabic) || ! empty($this->quote_source)) {
            return '';
        }

        return 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir.';
    }

    /**
     * Get the resolved quote source reference.
     */
    public function getQuoteSourceTextAttribute(): string
    {
        if (! empty($this->quote_source)) {
            return $this->quote_source;
        }

        if (! empty($this->quote_arabic) || ! empty($this->quote_content)) {
            return '';
        }

        return 'QS. Ar-Rum: 21';
    }

    /**
     * Get the resolved ISO 8601 target datetime string with timezone offset for live countdown timers.
     */
    public function getCountdownTargetIsoAttribute(): ?string
    {
        if (! $this->wedding_date) {
            return null;
        }

        $timeStr = $this->wedding_time;
        if (! $timeStr && $this->relationLoaded('events') && $this->events->isNotEmpty()) {
            $firstEvent = $this->events->sortBy('start_time')->first();
            if ($firstEvent?->start_time) {
                $timeStr = $firstEvent->start_time->format('H:i');
            }
        }

        $timeStr = $timeStr ?: '08:00';
        $tz = $this->timezone ?: 'Asia/Jakarta';
        $dateStr = $this->wedding_date->format('Y-m-d');

        try {
            return Carbon::parse("{$dateStr} {$timeStr}:00", $tz)->toIso8601String();
        } catch (\Throwable $e) {
            return "{$dateStr}T{$timeStr}:00+07:00";
        }
    }

    /**
     * Get human-readable timezone label (e.g., WIB (UTC+7), WITA (UTC+8), WIT (UTC+9)).
     */
    public function getTimezoneLabelAttribute(): string
    {
        return match ($this->timezone) {
            'Asia/Jakarta' => 'WIB (UTC+7)',
            'Asia/Makassar' => 'WITA (UTC+8)',
            'Asia/Jayapura' => 'WIT (UTC+9)',
            'Asia/Singapore' => 'SGT (UTC+8)',
            'Asia/Tokyo' => 'JST (UTC+9)',
            'Europe/London' => 'GMT/BST (UTC+0/+1)',
            'America/New_York' => 'EST/EDT (UTC-5/-4)',
            'UTC' => 'UTC',
            default => $this->timezone ?: 'WIB (UTC+7)',
        };
    }

    /**
     * Get formatted wedding time display string (e.g. 08:00 WIB).
     */
    public function getFormattedWeddingTimeAttribute(): string
    {
        $time = $this->wedding_time ?: '08:00';
        $tzShort = match ($this->timezone) {
            'Asia/Jakarta' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => $this->timezone_label,
        };

        return "{$time} {$tzShort}";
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

    /**
     * Get bride profile photo URL with fallback to first gallery photo.
     */
    public function getBridePhotoUrlAttribute(): ?string
    {
        if ($this->bride_photo) {
            return Storage::disk('public')->url($this->bride_photo);
        }

        return $this->galleryPhotos->first()?->url;
    }

    /**
     * Get groom profile photo URL with fallback to second gallery photo.
     */
    public function getGroomPhotoUrlAttribute(): ?string
    {
        if ($this->groom_photo) {
            return Storage::disk('public')->url($this->groom_photo);
        }

        return $this->galleryPhotos->skip(1)->first()?->url;
    }

    /**
     * Get sanitized bride Instagram username without @ prefix.
     */
    public function getBrideInstagramCleanAttribute(): ?string
    {
        return $this->bride_instagram ? ltrim(trim($this->bride_instagram), '@') : null;
    }

    /**
     * Get sanitized groom Instagram username without @ prefix.
     */
    public function getGroomInstagramCleanAttribute(): ?string
    {
        return $this->groom_instagram ? ltrim(trim($this->groom_instagram), '@') : null;
    }

    /**
     * Get bride initial safely without passing null to mb_substr.
     */
    public function getBrideInitialAttribute(): string
    {
        $name = $this->bride_nickname ?: $this->bride_name ?: 'W';

        return mb_substr((string) $name, 0, 1);
    }

    /**
     * Get groom initial safely without passing null to mb_substr.
     */
    public function getGroomInitialAttribute(): string
    {
        $name = $this->groom_nickname ?: $this->groom_name ?: 'P';

        return mb_substr((string) $name, 0, 1);
    }

    /**
     * Get bride name with fallback for visual builder or uninitialized models.
     */
    public function getBrideNameTextAttribute(): string
    {
        return $this->bride_name ?: 'Nama Mempelai Wanita';
    }

    /**
     * Get groom name with fallback for visual builder or uninitialized models.
     */
    public function getGroomNameTextAttribute(): string
    {
        return $this->groom_name ?: 'Nama Mempelai Pria';
    }

    /**
     * Get combined couple title (e.g. "Bride & Groom").
     */
    public function getCoupleTitleAttribute(): string
    {
        $bride = $this->bride_nickname ?: $this->bride_name ?: 'Mempelai Wanita';
        $groom = $this->groom_nickname ?: $this->groom_name ?: 'Mempelai Pria';

        return "{$bride} & {$groom}";
    }

    /**
     * Check if couple names are still unconfigured or placeholder.
     */
    public function hasUnconfiguredSpouseNames(): bool
    {
        if (empty($this->bride_name) || empty($this->groom_name)) {
            return true;
        }

        $placeholders = ['pasangan', 'mempelai pria', 'mempelai wanita', 'groom', 'bride', 'nama mempelai pria', 'nama mempelai wanita'];
        $groomLower = strtolower(trim((string) $this->groom_name));
        $brideLower = strtolower(trim((string) $this->bride_name));

        return in_array($groomLower, $placeholders, true) || in_array($brideLower, $placeholders, true);
    }

    /**
     * Get couple/together photo URL with fallback to first gallery photo.
     */
    public function getCouplePhotoUrlAttribute(): ?string
    {
        if ($this->couple_photo) {
            return Storage::disk('public')->url($this->couple_photo);
        }

        return $this->galleryPhotos->first()?->url;
    }

    /**
     * Alias for couple photo URL (used for covers and hero banners).
     */
    public function getCoverPhotoUrlAttribute(): ?string
    {
        return $this->getCouplePhotoUrlAttribute();
    }

    /**
     * Get effective background music playback URL.
     */
    public function getMusicUrlAttribute(): ?string
    {
        if ($this->music_file) {
            return Storage::disk('public')->url($this->music_file);
        }

        if ($this->music_track_id && $this->musicTrack) {
            return $this->musicTrack->audio_url;
        }

        return $this->attributes['music_url'] ?? null;
    }

    /**
     * Get descriptive title for the currently selected music track.
     */
    public function getMusicTitleAttribute(): ?string
    {
        if ($this->music_file) {
            return 'Musik Kustom (File Unggahan Sendiri)';
        }

        if ($this->music_track_id && $this->musicTrack) {
            return $this->musicTrack->title.($this->musicTrack->artist ? ' - '.$this->musicTrack->artist : '');
        }

        if (! empty($this->attributes['music_url'])) {
            return 'Musik Eksternal';
        }

        return null;
    }

    public const PLAN_FREE = 'free';

    public const PLAN_BRONZE = 'bronze';

    public const PLAN_SILVER = 'silver';

    public const PLAN_GOLD = 'gold';

    /**
     * Get the dynamic PlanTier configuration for this couple.
     */
    public function tierSetting(): PlanTier
    {
        return PlanTier::getFor($this->plan ?? self::PLAN_FREE);
    }

    public function isFree(): bool
    {
        return ($this->plan ?? self::PLAN_FREE) === self::PLAN_FREE;
    }

    public function isBronze(): bool
    {
        return ($this->plan ?? '') === self::PLAN_BRONZE;
    }

    public function isSilver(): bool
    {
        return ($this->plan ?? '') === self::PLAN_SILVER;
    }

    public function isGold(): bool
    {
        return in_array($this->plan ?? '', [self::PLAN_GOLD, 'premium'], true);
    }

    public function isPremium(): bool
    {
        return ! $this->isFree();
    }

    /**
     * Check if the couple is already at the highest tier (Gold / VIP).
     */
    public function isHighestTier(): bool
    {
        return $this->tierSetting()->isHighestTier();
    }

    /**
     * Check if the couple can upgrade to the given target tier.
     */
    public function canUpgradeTo(PlanTier|string $targetTier): bool
    {
        $target = is_string($targetTier) ? PlanTier::getFor($targetTier) : $targetTier;

        return $target->rank() > $this->tierSetting()->rank();
    }

    public function getPlanLabelAttribute(): string
    {
        return $this->tierSetting()->name;
    }

    public function getPlanBadgeClassAttribute(): string
    {
        return match ($this->tierSetting()->badge_color) {
            'amber' => 'bg-amber-100 text-amber-900 border border-amber-300',
            'slate' => 'bg-slate-100 text-slate-900 border border-slate-300',
            'yellow' => 'bg-yellow-100 text-yellow-900 border border-yellow-400 font-bold',
            default => 'bg-stone-100 text-stone-700 border border-stone-200',
        };
    }

    public function getGuestsLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_guests;
    }

    public function getGalleryLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_gallery_photos;
    }

    public function getEventsLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_events;
    }

    public function getGiftAccountsLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_gift_accounts;
    }

    public function getLoveStoriesLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_love_stories;
    }

    public function canAddGuest(int $count = 1): bool
    {
        $limit = $this->guests_limit;
        if ($limit === null) {
            return true;
        }

        return ($this->guests()->count() + $count) <= $limit;
    }

    public function canAddGalleryPhoto(): bool
    {
        $limit = $this->gallery_limit;
        if ($limit === null) {
            return true;
        }

        return $this->galleryPhotos()->count() < $limit;
    }

    public function canUploadVideo(): bool
    {
        return (bool) $this->tierSetting()->can_video;
    }

    public function getVideoLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_videos;
    }

    public function canAddVideo(): bool
    {
        if (! $this->canUploadVideo()) {
            return false;
        }

        $limit = $this->video_limit;
        if ($limit === null) {
            return true;
        }

        return $this->coupleVideos()->count() < $limit;
    }

    public function canAddEvent(): bool
    {
        $limit = $this->events_limit;
        if ($limit === null) {
            return true;
        }

        return $this->events()->count() < $limit;
    }

    public function canAddGiftAccount(): bool
    {
        $limit = $this->gift_accounts_limit;
        if ($limit === null) {
            return true;
        }

        return $this->giftAccounts()->count() < $limit;
    }

    public function canAddLoveStory(int $count = 1): bool
    {
        $limit = $this->love_stories_limit;
        if ($limit === null) {
            return true; // unlimited
        }

        return ($this->loveStories()->count() + $count) <= $limit;
    }

    public function remainingLoveStories(): ?int
    {
        $limit = $this->love_stories_limit;
        if ($limit === null) {
            return null; // unlimited
        }

        return max(0, $limit - $this->loveStories()->count());
    }

    public function isTimelineStory(): bool
    {
        return ($this->story_mode ?? 'timeline') === 'timeline';
    }

    public function isNarrativeStory(): bool
    {
        return ($this->story_mode ?? 'timeline') === 'narrative';
    }

    public function hasLoveStoryContent(): bool
    {
        if ($this->isNarrativeStory()) {
            return ! empty(trim((string) $this->story));
        }

        return $this->loveStories->isNotEmpty() || ! empty(trim((string) $this->story));
    }

    public function canUseCustomMusic(): bool
    {
        return (bool) $this->tierSetting()->can_custom_music;
    }

    public function canUseCalendarSync(): bool
    {
        return (bool) $this->tierSetting()->can_calendar_sync;
    }

    public function canUseSegmentation(): bool
    {
        return (bool) $this->tierSetting()->can_guest_segmentation;
    }

    public function canUsePhotobooth(): bool
    {
        return (bool) $this->tierSetting()->can_photobooth;
    }

    public function getPhotoboothFramesLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_photobooth_frames;
    }

    public function getPhotoboothPhotosLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_photobooth_photos;
    }

    public function canAddPhotoboothFrame(int $count = 1): bool
    {
        if (! $this->canUsePhotobooth()) {
            return false;
        }

        $limit = $this->photobooth_frames_limit;
        if ($limit === null) {
            return true; // unlimited
        }

        return ($this->photoboothFrames()->count() + $count) <= $limit;
    }

    public function canReceivePhotoboothPhoto(int $count = 1): bool
    {
        if (! $this->canUsePhotobooth()) {
            return false;
        }

        $limit = $this->photobooth_photos_limit;
        if ($limit === null) {
            return true; // unlimited
        }

        return ($this->photoboothPhotos()->count() + $count) <= $limit;
    }

    public function canUseWhatsappBlaster(): bool
    {
        return (bool) $this->tierSetting()->can_whatsapp_blaster;
    }

    public function getWhatsappBlastBatchLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_whatsapp_blast_batch;
    }

    public function canBlastWhatsappBatch(int $count = 1): bool
    {
        if (! $this->canUseWhatsappBlaster()) {
            return false;
        }

        $limit = $this->whatsapp_blast_batch_limit;
        if ($limit === null) {
            return true; // unlimited
        }

        return $count <= $limit;
    }

    public function totalGuestsWhatsappSent(): int
    {
        return $this->guests()->where('whatsapp_send_status', 'sent')->orWhereNotNull('whatsapp_sent_at')->where('couple_id', $this->id)->count();
    }

    public function totalGuestsWhatsappUnsent(): int
    {
        return $this->guests()->where(function ($q) {
            $q->where('whatsapp_send_status', 'unsent')->orWhereNull('whatsapp_send_status');
        })->whereNull('whatsapp_sent_at')->where('couple_id', $this->id)->count();
    }

    public function canRemoveWatermark(): bool
    {
        return (bool) $this->tierSetting()->can_remove_watermark;
    }

    public function shouldShowWatermark(): bool
    {
        if (! $this->canRemoveWatermark()) {
            return true;
        }

        return (bool) ($this->show_watermark ?? true);
    }

    public function canUseTemplate(Template $template): bool
    {
        $allowedTiers = $this->tierSetting()->allowed_template_tiers ?? ['free'];

        return in_array($template->tier ?? 'free', $allowedTiers, true);
    }

    public function canUseQrCheckin(): bool
    {
        return (bool) $this->tierSetting()->can_qr_checkin;
    }

    public function totalGuestsCheckedIn(): int
    {
        return $this->guests()->where('checkin_status', 'checked_in')->count();
    }

    public function totalActualPaxCheckedIn(): int
    {
        return (int) $this->guests()->where('checkin_status', 'checked_in')->sum('actual_pax');
    }

    public function totalSouvenirsDistributed(): int
    {
        return $this->guests()->where('souvenir_claimed', true)->count();
    }

    public function remainingSouvenirs(): int
    {
        $stocked = (int) ($this->total_souvenirs_stocked ?? 0);
        $given = $this->totalSouvenirsDistributed();

        return max(0, $stocked - $given);
    }

    public function checkedInGuestsPercentage(): int
    {
        $total = $this->guests()->count();
        if ($total === 0) {
            return 0;
        }

        return (int) round(($this->totalGuestsCheckedIn() / $total) * 100);
    }

    public function canUseSeatingChart(): bool
    {
        return (bool) $this->tierSetting()->can_seating_chart;
    }

    public function getSeatingTablesLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_seating_tables;
    }

    public function canAddSeatingTable(int $count = 1): bool
    {
        if (! $this->canUseSeatingChart()) {
            return false;
        }

        $limit = $this->seating_tables_limit;
        if ($limit === null) {
            return true; // unlimited
        }

        return ($this->seatingTables()->count() + $count) <= $limit;
    }

    public function canUseGiftRegistry(): bool
    {
        return (bool) $this->tierSetting()->can_gift_registry;
    }

    public function getGiftRegistriesLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_gift_registries;
    }

    public function canAddGiftRegistry(int $count = 1): bool
    {
        if (! $this->canUseGiftRegistry()) {
            return false;
        }

        $limit = $this->gift_registries_limit;
        if ($limit === null) {
            return true; // unlimited
        }

        return ($this->giftRegistries()->count() + $count) <= $limit;
    }

    public function canUseBudgetPlanner(): bool
    {
        return (bool) $this->tierSetting()->can_budget_planner;
    }

    public function getBudgetExpensesLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_budget_expenses;
    }

    public function canAddBudgetExpense(int $count = 1): bool
    {
        if (! $this->canUseBudgetPlanner()) {
            return false;
        }

        $limit = $this->budget_expenses_limit;
        if ($limit === null) {
            return true; // unlimited
        }

        return ($this->budgetExpenses()->count() + $count) <= $limit;
    }

    public function canBulkDownloadAlbum(): bool
    {
        return (bool) $this->tierSetting()->can_bulk_download_album;
    }

    public function getBulkDownloadPhotosLimitAttribute(): ?int
    {
        return $this->tierSetting()->max_bulk_download_photos;
    }

    public function canUseVisualBuilder(): bool
    {
        return (bool) ($this->tierSetting()->can_visual_builder ?? true);
    }

    /**
     * Initialize default budget categories if couple has none.
     */
    public function initializeDefaultBudgetCategories(): void
    {
        if ($this->budgetCategories()->exists()) {
            return;
        }

        $presets = BudgetCategory::defaultPresets();
        foreach ($presets as $index => $preset) {
            $this->budgetCategories()->create([
                'name' => $preset['name'],
                'icon' => $preset['icon'],
                'allocated_budget' => $preset['allocated'],
                'sort_order' => $index + 1,
            ]);
        }
    }
}
