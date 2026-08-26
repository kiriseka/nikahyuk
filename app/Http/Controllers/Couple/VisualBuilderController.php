<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\MusicTrack;
use App\Models\Template;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;

class VisualBuilderController extends Controller
{
    /**
     * Display the main Visual Builder interface on the real invitation template.
     */
    public function index(Request $request, Couple $couple): View|RedirectResponse
    {
        if (! $couple->canUseVisualBuilder()) {
            return redirect()->route('couple.dashboard', $couple)
                ->with('error', 'Fitur Visual Builder (Live In-Place Editor) belum aktif pada paket akun Anda. Silakan hubungi Admin atau tingkatkan paket akun Anda.')
                ->with('show_upsell', [
                    'title' => '🎨 Akses Visual Builder',
                    'message' => 'Nikmati pengalaman mengedit undangan pernikahan secara interaktif langsung pada tampilan undangan (WYSIWYG) dengan Visual Builder!',
                    'icon' => '🎨',
                ]);
        }

        $couple->load([
            'template',
            'theme',
            'events',
            'galleryPhotos',
            'giftAccounts',
            'guestbookMessages',
            'loveStories',
            'musicTrack',
            'coupleVideos',
        ]);

        $availableSections = Couple::defaultSections();
        $currentSections = $couple->sections_config ?? $availableSections;
        $musicTracks = MusicTrack::active()->get();
        $templates = Template::active()->orderBy('name')->get();
        $sampleGuests = $couple->guests()->limit(15)->get();

        $guest = null;
        if ($request->filled('guest_id')) {
            $guest = $couple->guests()->find($request->query('guest_id'));
        } elseif ($request->filled('t')) {
            $guest = $couple->guests()->where('unique_token', $request->query('t'))->first();
        }

        $guestName = $guest ? $guest->name : $request->query('to', 'Nama Tamu Undangan');
        $templateSlug = $couple->template?->slug ?? 'elegant';

        $events = $couple->getEventsForGuest($guest);
        $couple->setRelation('events', $events);

        return view("guest.templates.{$templateSlug}.show", [
            'couple' => $couple,
            'guest' => $guest,
            'guestName' => $guestName,
            'events' => $events,
            'availableSections' => $availableSections,
            'currentSections' => $currentSections,
            'musicTracks' => $musicTracks,
            'templates' => $templates,
            'sampleGuests' => $sampleGuests,
            'isBuilder' => true,
        ]);
    }

    /**
     * Render the live embedded template inside the builder iframe (if needed for desktop simulator).
     */
    public function preview(Request $request, Couple $couple): View
    {
        return $this->index($request, $couple);
    }

    /**
     * AJAX endpoint to update a single or multiple direct text fields on the couple model or section parts.
     */
    public function updateField(Request $request, Couple $couple): JsonResponse
    {
        if (! $couple->canUseVisualBuilder()) {
            return response()->json(['success' => false, 'message' => 'Fitur tidak diizinkan untuk paket ini.'], 403);
        }

        $validated = $request->validate([
            'field' => ['nullable', 'string'],
            'value' => ['nullable'],
            'section_key' => ['nullable', 'string'],
            'part' => ['nullable', 'string', 'in:title,subtitle,content'],
        ]);

        // 1. Handle Section Part Update (title, subtitle, content)
        if ($request->filled('section_key') && $request->filled('part')) {
            $sectionKey = $validated['section_key'];
            $part = $validated['part'];
            $value = (string) ($validated['value'] ?? '');

            $defaultSections = Couple::defaultSections();
            if (! array_key_exists($sectionKey, $defaultSections)) {
                return response()->json(['success' => false, 'message' => "Bagian modul {$sectionKey} tidak valid."], 422);
            }

            $currentConfig = $couple->sections_config ?? $defaultSections;
            $currentConfig[$sectionKey][$part] = trim($value);
            $couple->update(['sections_config' => $currentConfig]);

            return response()->json([
                'success' => true,
                'message' => 'Bagian berhasil diperbarui.',
                'section_key' => $sectionKey,
                'part' => $part,
                'value' => $value,
                'sections_config' => $currentConfig,
            ]);
        }

        // 2. Handle Couple Direct Model Attribute Update
        $field = $validated['field'] ?? null;
        $value = $validated['value'] ?? null;

        $allowedFields = [
            'bride_name',
            'bride_nickname',
            'bride_parents',
            'bride_instagram',
            'groom_name',
            'groom_nickname',
            'groom_parents',
            'groom_instagram',
            'cover_title',
            'greeting_badge',
            'wedding_date',
            'wedding_time',
            'timezone',
            'quote_arabic',
            'quote_content',
            'quote_source',
            'venue_name',
            'venue_address',
            'venue_maps_url',
            'story',
            'music_track_id',
        ];

        if (! $field || ! in_array($field, $allowedFields, true)) {
            return response()->json(['success' => false, 'message' => "Field {$field} tidak diizinkan."], 422);
        }

        $updates = [$field => $value];

        // Sanitize Instagram usernames
        if (in_array($field, ['bride_instagram', 'groom_instagram'], true) && $value !== null) {
            $clean = preg_replace('#^https?://(?:www\.)?instagram\.com/#i', '', trim((string) $value));
            $clean = ltrim(trim($clean, '/'), '@');
            $value = $clean;
            $updates[$field] = $value;
        }

        // If updating venue_maps_url, extract coordinates automatically
        if ($field === 'venue_maps_url' && ! empty($value)) {
            $coords = Couple::extractCoordinatesFromMapsUrl((string) $value);
            if ($coords['lat'] !== null && $coords['lng'] !== null) {
                $updates['venue_lat'] = $coords['lat'];
                $updates['venue_lng'] = $coords['lng'];
            }
        }

        // If setting music track from library, clear uploaded file
        if ($field === 'music_track_id') {
            if ($value && $couple->music_file && Storage::disk('public')->exists($couple->music_file)) {
                Storage::disk('public')->delete($couple->music_file);
            }
            $updates['music_file'] = null;
        }

        $couple->update($updates);

        return response()->json([
            'success' => true,
            'message' => 'Perubahan berhasil disimpan.',
            'field' => $field,
            'value' => $value,
            'couple' => [
                'full_name' => $couple->full_name,
                'bride_name' => $couple->bride_name,
                'groom_name' => $couple->groom_name,
                'cover_title_text' => $couple->cover_title_text,
                'greeting_badge_text' => $couple->greeting_badge_text,
                'quote_arabic_text' => $couple->quote_arabic_text,
                'quote_content_text' => $couple->quote_content_text,
                'quote_source_text' => $couple->quote_source_text,
                'maps_url' => $couple->maps_url,
                'music_title' => $couple->music_title,
                'music_url' => $couple->music_url,
            ],
        ]);
    }

    /**
     * AJAX endpoint to upload bride, groom, or couple photo.
     */
    public function uploadPhoto(Request $request, Couple $couple): JsonResponse
    {
        if (! $couple->canUseVisualBuilder()) {
            return response()->json(['success' => false, 'message' => 'Akses tidak diizinkan.'], 403);
        }

        $request->validate([
            'photo_type' => ['required', 'string', 'in:couple_photo,bride_photo,groom_photo'],
            'photo' => ['required', 'image', 'mimes:jpeg,png,webp,jpg', 'max:10240'],
        ]);

        $photoType = $request->input('photo_type');
        $file = $request->file('photo');

        $oldPath = $couple->{$photoType};
        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $compressed = Image::decode($file)->scaleDown(width: 1400)->encodeUsingFileExtension('webp', quality: 85);
        $prefix = str_replace('_photo', '', $photoType);
        $newPath = "couples/{$couple->id}/{$prefix}_".now()->timestamp.'.webp';
        Storage::disk('public')->put($newPath, (string) $compressed);

        $couple->update([$photoType => $newPath]);

        $url = Storage::disk('public')->url($newPath);

        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil diperbarui.',
            'photo_type' => $photoType,
            'url' => $url,
        ]);
    }

    /**
     * AJAX endpoint to remove a photo.
     */
    public function removePhoto(Request $request, Couple $couple): JsonResponse
    {
        if (! $couple->canUseVisualBuilder()) {
            return response()->json(['success' => false, 'message' => 'Akses tidak diizinkan.'], 403);
        }

        $request->validate([
            'photo_type' => ['required', 'string', 'in:couple_photo,bride_photo,groom_photo'],
        ]);

        $photoType = $request->input('photo_type');
        $oldPath = $couple->{$photoType};
        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $couple->update([$photoType => null]);

        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil dihapus.',
            'photo_type' => $photoType,
        ]);
    }

    /**
     * AJAX endpoint to toggle a section on/off or change its title.
     */
    public function toggleSection(Request $request, Couple $couple): JsonResponse
    {
        if (! $couple->canUseVisualBuilder()) {
            return response()->json(['success' => false, 'message' => 'Akses tidak diizinkan.'], 403);
        }

        $request->validate([
            'section_key' => ['required', 'string'],
            'enabled' => ['nullable', 'boolean'],
            'title' => ['nullable', 'string', 'max:100'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'content' => ['nullable', 'string', 'max:1000'],
        ]);

        $sectionKey = $request->input('section_key');
        $defaultSections = Couple::defaultSections();

        if (! array_key_exists($sectionKey, $defaultSections)) {
            return response()->json(['success' => false, 'message' => "Bagian modul {$sectionKey} tidak valid."], 422);
        }

        $currentConfig = $couple->sections_config ?? $defaultSections;

        if ($request->has('enabled')) {
            $currentConfig[$sectionKey]['enabled'] = $request->boolean('enabled');
        }

        if ($request->has('title')) {
            $currentConfig[$sectionKey]['title'] = trim((string) $request->input('title'));
        }

        if ($request->has('subtitle')) {
            $currentConfig[$sectionKey]['subtitle'] = trim((string) $request->input('subtitle'));
        }

        if ($request->has('content')) {
            $currentConfig[$sectionKey]['content'] = trim((string) $request->input('content'));
        }

        $couple->update(['sections_config' => $currentConfig]);

        return response()->json([
            'success' => true,
            'message' => 'Konfigurasi bagian berhasil disimpan.',
            'sections_config' => $currentConfig,
            'section_key' => $sectionKey,
        ]);
    }

    /**
     * AJAX endpoint to customize theme colors and typography.
     */
    public function updateTheme(Request $request, Couple $couple): JsonResponse
    {
        if (! $couple->canUseVisualBuilder()) {
            return response()->json(['success' => false, 'message' => 'Akses tidak diizinkan.'], 403);
        }

        $validated = $request->validate([
            'primary_color' => ['nullable', 'string', 'max:20'],
            'secondary_color' => ['nullable', 'string', 'max:20'],
            'accent_color' => ['nullable', 'string', 'max:20'],
            'font_family' => ['nullable', 'string', 'max:50'],
        ]);

        $templateId = $couple->template_id ?? Template::value('id') ?? 1;

        $theme = $couple->theme()->updateOrCreate(
            ['couple_id' => $couple->id],
            array_merge([
                'template_id' => $templateId,
                'primary_color' => '#c9a87c',
                'secondary_color' => '#f5f0ea',
                'accent_color' => '#8b6f47',
                'font_family' => 'Cormorant Garamond',
            ], array_filter($validated, fn ($val) => $val !== null))
        );

        return response()->json([
            'success' => true,
            'message' => 'Tema berhasil diperbarui.',
            'theme' => $theme,
        ]);
    }

    /**
     * AJAX endpoint to reorder sections.
     */
    public function reorderSections(Request $request, Couple $couple): JsonResponse
    {
        if (! $couple->canUseVisualBuilder()) {
            return response()->json(['success' => false, 'message' => 'Akses tidak diizinkan.'], 403);
        }

        $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'string'],
        ]);

        $defaultSections = array_keys(Couple::defaultSections());
        $requestedOrder = $request->input('order');

        // Filter only valid section keys
        $validOrder = array_values(array_intersect($requestedOrder, $defaultSections));
        $missing = array_diff($defaultSections, $validOrder);
        $finalOrder = array_values(array_merge($validOrder, $missing));

        $currentConfig = $couple->sections_config ?? Couple::defaultSections();
        $currentConfig['_order'] = $finalOrder;

        $couple->update(['sections_config' => $currentConfig]);

        return response()->json([
            'success' => true,
            'message' => 'Urutan bagian berhasil diperbarui.',
            'order' => $finalOrder,
        ]);
    }
}
