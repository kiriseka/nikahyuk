<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlanTier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanTierController extends Controller
{
    /**
     * Display all plan tiers with full configuration controls.
     */
    public function index(): View
    {
        $tiers = PlanTier::orderBy('sort_order')->get();

        if ($tiers->isEmpty()) {
            foreach (PlanTier::defaultDefinitions() as $tierData) {
                PlanTier::create($tierData);
            }
            $tiers = PlanTier::orderBy('sort_order')->get();
        }

        return view('admin.plan-tiers.index', compact('tiers'));
    }

    /**
     * Update dynamic settings, limits, and pricing for a specific plan tier.
     */
    public function update(Request $request, PlanTier $planTier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'max_guests' => ['nullable', 'integer', 'min:1'],
            'max_gallery_photos' => ['nullable', 'integer', 'min:1'],
            'max_events' => ['nullable', 'integer', 'min:1'],
            'max_gift_accounts' => ['nullable', 'integer', 'min:1'],
            'max_love_stories' => ['nullable', 'integer', 'min:1'],
            'max_photobooth_frames' => ['nullable', 'integer', 'min:1'],
            'max_photobooth_photos' => ['nullable', 'integer', 'min:1'],
            'max_seating_tables' => ['nullable', 'integer', 'min:1'],
            'max_gift_registries' => ['nullable', 'integer', 'min:1'],
            'max_budget_expenses' => ['nullable', 'integer', 'min:1'],
            'max_bulk_download_photos' => ['nullable', 'integer', 'min:1'],
            'max_whatsapp_blast_batch' => ['nullable', 'integer', 'min:1'],
            'max_videos' => ['nullable', 'integer', 'min:1'],
            'allowed_template_tiers' => ['nullable', 'array'],
            'allowed_template_tiers.*' => ['string', 'in:free,bronze,silver,gold'],
            'description' => ['nullable', 'string', 'max:500'],
            'can_remove_watermark' => ['nullable'],
            'can_custom_music' => ['nullable'],
            'can_calendar_sync' => ['nullable'],
            'can_guest_segmentation' => ['nullable'],
            'can_whatsapp_blaster' => ['nullable'],
            'can_qr_checkin' => ['nullable'],
            'can_photobooth' => ['nullable'],
            'can_seating_chart' => ['nullable'],
            'can_gift_registry' => ['nullable'],
            'can_budget_planner' => ['nullable'],
            'can_bulk_download_album' => ['nullable'],
            'can_video' => ['nullable'],
            'can_visual_builder' => ['nullable'],
            'is_active' => ['nullable'],
        ]);

        $planTier->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'max_guests' => $validated['max_guests'] ?? null,
            'max_gallery_photos' => $validated['max_gallery_photos'] ?? null,
            'max_events' => $validated['max_events'] ?? null,
            'max_gift_accounts' => $validated['max_gift_accounts'] ?? null,
            'max_love_stories' => $validated['max_love_stories'] ?? null,
            'max_photobooth_frames' => $validated['max_photobooth_frames'] ?? null,
            'max_photobooth_photos' => $validated['max_photobooth_photos'] ?? null,
            'max_seating_tables' => $validated['max_seating_tables'] ?? null,
            'max_gift_registries' => $validated['max_gift_registries'] ?? null,
            'max_budget_expenses' => $validated['max_budget_expenses'] ?? null,
            'max_bulk_download_photos' => $validated['max_bulk_download_photos'] ?? null,
            'max_whatsapp_blast_batch' => $validated['max_whatsapp_blast_batch'] ?? null,
            'max_videos' => $validated['max_videos'] ?? null,
            'allowed_template_tiers' => $validated['allowed_template_tiers'] ?? ['free'],
            'description' => $validated['description'] ?? null,
            'can_remove_watermark' => $request->boolean('can_remove_watermark'),
            'can_custom_music' => $request->boolean('can_custom_music'),
            'can_calendar_sync' => $request->boolean('can_calendar_sync'),
            'can_guest_segmentation' => $request->boolean('can_guest_segmentation'),
            'can_whatsapp_blaster' => $request->boolean('can_whatsapp_blaster'),
            'can_qr_checkin' => $request->boolean('can_qr_checkin'),
            'can_photobooth' => $request->boolean('can_photobooth'),
            'can_seating_chart' => $request->boolean('can_seating_chart'),
            'can_gift_registry' => $request->boolean('can_gift_registry'),
            'can_budget_planner' => $request->boolean('can_budget_planner'),
            'can_bulk_download_album' => $request->boolean('can_bulk_download_album'),
            'can_video' => $request->boolean('can_video'),
            'can_visual_builder' => $request->boolean('can_visual_builder'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.plan-tiers.index')
            ->with('success', "Konfigurasi Paket '{$planTier->name}' berhasil diperbarui.");
    }
}
