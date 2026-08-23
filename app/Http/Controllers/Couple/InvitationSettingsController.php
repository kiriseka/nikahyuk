<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvitationSettingsController extends Controller
{
    /**
     * Show the invitation content & modular section settings form.
     */
    public function edit(Couple $couple): View
    {
        $couple->load(['template', 'theme', 'events', 'galleryPhotos', 'giftAccounts']);

        $availableSections = Couple::defaultSections();
        $currentConfig = $couple->sections_config ?? $availableSections;

        return view('couple.invitation-settings', compact('couple', 'availableSections', 'currentConfig'));
    }

    /**
     * Update the couple's wedding story, details, and active modular sections.
     * Note: template_id cannot be changed by the couple (Admin only).
     */
    public function update(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'story' => ['nullable', 'string', 'max:5000'],
            'music_url' => ['nullable', 'url', 'max:500'],
            'venue_name' => ['nullable', 'string', 'max:255'],
            'venue_address' => ['nullable', 'string', 'max:1000'],
            'venue_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'venue_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'sections' => ['nullable', 'array'],
            'section_titles' => ['nullable', 'array'],
            'section_titles.*' => ['nullable', 'string', 'max:100'],
        ]);

        $defaultSections = Couple::defaultSections();
        $currentConfig = $couple->sections_config ?? $defaultSections;
        $submittedSections = $request->input('sections', []);
        $submittedTitles = $request->input('section_titles', []);

        $newSectionsConfig = [];
        foreach ($defaultSections as $key => $default) {
            $isAllowed = (bool) ($currentConfig[$key]['allowed'] ?? true);

            $newSectionsConfig[$key] = [
                'allowed' => $isAllowed,
                'enabled' => $isAllowed && isset($submittedSections[$key]) && (bool) $submittedSections[$key],
                'title' => ! empty($submittedTitles[$key]) ? trim($submittedTitles[$key]) : ($currentConfig[$key]['title'] ?? $default['title']),
            ];
        }

        $storyAllowed = (bool) ($currentConfig['story']['allowed'] ?? true);
        $musicAllowed = (bool) ($currentConfig['music']['allowed'] ?? true);

        $couple->update([
            'story' => $storyAllowed ? ($validated['story'] ?? null) : $couple->story,
            'music_url' => $musicAllowed ? ($validated['music_url'] ?? null) : $couple->music_url,
            'venue_name' => $validated['venue_name'] ?? null,
            'venue_address' => $validated['venue_address'] ?? null,
            'venue_lat' => $validated['venue_lat'] ?? null,
            'venue_lng' => $validated['venue_lng'] ?? null,
            'sections_config' => $newSectionsConfig,
        ]);

        return redirect()
            ->route('couple.invitation-settings.edit', $couple)
            ->with('success', 'Pengaturan konten dan tampilan undangan berhasil disimpan.');
    }
}
