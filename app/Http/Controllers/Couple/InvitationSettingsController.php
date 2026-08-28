<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\MusicTrack;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;

class InvitationSettingsController extends Controller
{
    /**
     * Show the invitation content & modular section settings form.
     */
    public function edit(Couple $couple): View
    {
        $couple->load(['template', 'theme', 'events', 'galleryPhotos', 'giftAccounts', 'musicTrack']);

        $availableSections = Couple::defaultSections();
        $currentConfig = $couple->sections_config ?? $availableSections;
        $musicTracks = MusicTrack::active()->get();

        return view('couple.invitation-settings', compact('couple', 'availableSections', 'currentConfig', 'musicTracks'));
    }

    /**
     * Update the couple's wedding profile, story, details, and active modular sections.
     * Note: template_id cannot be changed by the couple (Admin only).
     */
    public function update(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'bride_name' => ['required', 'string', 'max:255'],
            'bride_nickname' => ['nullable', 'string', 'max:100'],
            'bride_parents' => ['nullable', 'string', 'max:255'],
            'bride_instagram' => ['nullable', 'string', 'max:100'],
            'bride_photo' => ['nullable', 'image', 'mimes:jpeg,png,webp,jpg', 'max:5120'],
            'remove_bride_photo' => ['nullable', 'boolean'],

            'groom_name' => ['required', 'string', 'max:255'],
            'groom_nickname' => ['nullable', 'string', 'max:100'],
            'groom_parents' => ['nullable', 'string', 'max:255'],
            'groom_instagram' => ['nullable', 'string', 'max:100'],
            'groom_photo' => ['nullable', 'image', 'mimes:jpeg,png,webp,jpg', 'max:5120'],
            'remove_groom_photo' => ['nullable', 'boolean'],

            'couple_photo' => ['nullable', 'image', 'mimes:jpeg,png,webp,jpg', 'max:10240'],
            'remove_couple_photo' => ['nullable', 'boolean'],

            'cover_title' => ['nullable', 'string', 'max:100'],
            'greeting_badge' => ['nullable', 'string', 'max:100'],
            'wedding_date' => ['nullable', 'date'],
            'wedding_time' => ['nullable', 'string', 'max:10'],
            'timezone' => ['nullable', 'string', 'max:50'],
            'quote_arabic' => ['nullable', 'string', 'max:2000'],
            'quote_content' => ['nullable', 'string', 'max:3000'],
            'quote_source' => ['nullable', 'string', 'max:100'],
            'music_mode' => ['nullable', 'string', 'in:library,custom,none'],
            'music_track_id' => ['nullable', 'exists:music_tracks,id'],
            'music_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:5120'], // 5MB upload cap to conserve server storage
            'remove_music' => ['nullable', 'boolean'],
            'venue_name' => ['nullable', 'string', 'max:255'],
            'venue_address' => ['nullable', 'string', 'max:1000'],
            'venue_maps_url' => ['nullable', 'string', 'max:2000'],
            'venue_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'venue_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'sections' => ['nullable', 'array'],
            'section_titles' => ['nullable', 'array'],
            'section_titles.*' => ['nullable', 'string', 'max:100'],
        ]);

        // Process Bride Photo
        $bridePhotoPath = $couple->bride_photo;
        if ($request->hasFile('bride_photo')) {
            if ($couple->bride_photo && Storage::disk('public')->exists($couple->bride_photo)) {
                Storage::disk('public')->delete($couple->bride_photo);
            }
            $file = $request->file('bride_photo');
            $compressed = Image::decode($file)->scaleDown(width: 1200)->encodeUsingFileExtension('webp', quality: 85);
            $bridePhotoPath = "couples/{$couple->id}/bride_".now()->timestamp.'.webp';
            Storage::disk('public')->put($bridePhotoPath, (string) $compressed);
        } elseif ($request->boolean('remove_bride_photo')) {
            if ($couple->bride_photo && Storage::disk('public')->exists($couple->bride_photo)) {
                Storage::disk('public')->delete($couple->bride_photo);
            }
            $bridePhotoPath = null;
        }

        // Process Groom Photo
        $groomPhotoPath = $couple->groom_photo;
        if ($request->hasFile('groom_photo')) {
            if ($couple->groom_photo && Storage::disk('public')->exists($couple->groom_photo)) {
                Storage::disk('public')->delete($couple->groom_photo);
            }
            $file = $request->file('groom_photo');
            $compressed = Image::decode($file)->scaleDown(width: 1200)->encodeUsingFileExtension('webp', quality: 85);
            $groomPhotoPath = "couples/{$couple->id}/groom_".now()->timestamp.'.webp';
            Storage::disk('public')->put($groomPhotoPath, (string) $compressed);
        } elseif ($request->boolean('remove_groom_photo')) {
            if ($couple->groom_photo && Storage::disk('public')->exists($couple->groom_photo)) {
                Storage::disk('public')->delete($couple->groom_photo);
            }
            $groomPhotoPath = null;
        }

        // Process Couple / Cover Photo
        $couplePhotoPath = $couple->couple_photo;
        if ($request->hasFile('couple_photo')) {
            if ($couple->couple_photo && Storage::disk('public')->exists($couple->couple_photo)) {
                Storage::disk('public')->delete($couple->couple_photo);
            }
            $file = $request->file('couple_photo');
            $compressed = Image::decode($file)->scaleDown(width: 1600)->encodeUsingFileExtension('webp', quality: 85);
            $couplePhotoPath = "couples/{$couple->id}/couple_".now()->timestamp.'.webp';
            Storage::disk('public')->put($couplePhotoPath, (string) $compressed);
        } elseif ($request->boolean('remove_couple_photo')) {
            if ($couple->couple_photo && Storage::disk('public')->exists($couple->couple_photo)) {
                Storage::disk('public')->delete($couple->couple_photo);
            }
            $couplePhotoPath = null;
        }

        $defaultSections = Couple::defaultSections();
        $currentConfig = $couple->sections_config ?? $defaultSections;
        $hasSubmittedSections = $request->has('sections');
        $submittedSections = $request->input('sections', []);
        $submittedTitles = $request->input('section_titles', []);

        $newSectionsConfig = [];
        foreach ($defaultSections as $key => $default) {
            $isAllowed = (bool) ($currentConfig[$key]['allowed'] ?? true);

            $isEnabled = $hasSubmittedSections
                ? ($isAllowed && isset($submittedSections[$key]) && (bool) $submittedSections[$key])
                : (bool) ($currentConfig[$key]['enabled'] ?? $default['enabled']);

            $newSectionsConfig[$key] = [
                'allowed' => $isAllowed,
                'enabled' => $isEnabled,
                'title' => ! empty($submittedTitles[$key]) ? trim($submittedTitles[$key]) : ($currentConfig[$key]['title'] ?? $default['title']),
            ];
        }

        $storyAllowed = (bool) ($currentConfig['story']['allowed'] ?? true);
        $musicAllowed = (bool) ($currentConfig['music']['allowed'] ?? true);

        // Process Background Music (Library Track or Custom Upload)
        $musicFilePath = $couple->music_file;
        $musicTrackId = $couple->music_track_id;

        if ($musicAllowed) {
            if ($request->hasFile('music_file')) {
                if (! $couple->canUseCustomMusic()) {
                    return back()->withInput()->withErrors([
                        'music_file' => 'Fitur upload lagu MP3 sendiri hanya tersedia pada Paket Silver dan Gold VIP. Silakan pilih lagu dari Pustaka Musik atau upgrade paket akun Anda.',
                    ])->with('show_upsell', [
                        'title' => '🎵 Upload Lagu MP3 Kustom',
                        'message' => 'Fitur mengunggah lagu MP3 sendiri hanya tersedia mulai dari <strong>Paket Silver (Rp 99.000)</strong> dan <strong>Gold VIP</strong>.<br><br>Tingkatkan paket akun Anda untuk mengunggah lagu pilihan sendiri!',
                        'icon' => '🎵',
                        'plan' => 'silver',
                    ]);
                }

                if ($couple->music_file && Storage::disk('public')->exists($couple->music_file)) {
                    Storage::disk('public')->delete($couple->music_file);
                }
                $file = $request->file('music_file');
                $filename = 'song_'.now()->timestamp.'.'.$file->getClientOriginalExtension();
                $musicFilePath = $file->storeAs("couples/{$couple->id}/music", $filename, 'public');
                $musicTrackId = null;
            } elseif ($request->filled('music_track_id')) {
                if ($couple->music_file && Storage::disk('public')->exists($couple->music_file)) {
                    Storage::disk('public')->delete($couple->music_file);
                }
                $musicFilePath = null;
                $musicTrackId = (int) $request->input('music_track_id');
            } elseif ($request->boolean('remove_music') || $request->input('music_mode') === 'none') {
                if ($couple->music_file && Storage::disk('public')->exists($couple->music_file)) {
                    Storage::disk('public')->delete($couple->music_file);
                }
                $musicFilePath = null;
                $musicTrackId = null;
            }
        }

        $mapsUrl = $validated['venue_maps_url'] ?? null;
        $venueLat = $validated['venue_lat'] ?? null;
        $venueLng = $validated['venue_lng'] ?? null;

        if (! empty($mapsUrl) && ($venueLat === null || $venueLng === null)) {
            $coords = Couple::extractCoordinatesFromMapsUrl($mapsUrl);
            if ($coords['lat'] !== null && $coords['lng'] !== null) {
                $venueLat = $coords['lat'];
                $venueLng = $coords['lng'];
            }
        }

        $couple->update([
            'cover_title' => $request->has('cover_title') ? ($validated['cover_title'] ?? null) : $couple->cover_title,
            'greeting_badge' => $request->has('greeting_badge') ? ($validated['greeting_badge'] ?? null) : $couple->greeting_badge,

            'bride_name' => $validated['bride_name'],
            'bride_nickname' => $validated['bride_nickname'] ?? null,
            'bride_parents' => $validated['bride_parents'] ?? null,
            'bride_instagram' => $validated['bride_instagram'] ?? null,
            'bride_photo' => $bridePhotoPath,

            'groom_name' => $validated['groom_name'],
            'groom_nickname' => $validated['groom_nickname'] ?? null,
            'groom_parents' => $validated['groom_parents'] ?? null,
            'groom_instagram' => $validated['groom_instagram'] ?? null,
            'groom_photo' => $groomPhotoPath,

            'couple_photo' => $couplePhotoPath,

            'wedding_date' => $validated['wedding_date'] ?? null,
            'wedding_time' => $validated['wedding_time'] ?? '08:00',
            'timezone' => $validated['timezone'] ?? 'Asia/Jakarta',
            'quote_arabic' => $validated['quote_arabic'] ?? null,
            'quote_content' => $validated['quote_content'] ?? null,
            'quote_source' => $validated['quote_source'] ?? null,
            'music_file' => $musicAllowed ? $musicFilePath : $couple->music_file,
            'music_track_id' => $musicAllowed ? $musicTrackId : $couple->music_track_id,
            'venue_name' => $validated['venue_name'] ?? null,
            'venue_address' => $validated['venue_address'] ?? null,
            'venue_maps_url' => $mapsUrl,
            'venue_lat' => $venueLat,
            'venue_lng' => $venueLng,
            'sections_config' => $newSectionsConfig,
        ]);

        return redirect()
            ->route('couple.invitation-settings.edit', $couple)
            ->with('success', 'Pengaturan profil pasangan dan tampilan undangan berhasil disimpan.');
    }
}
