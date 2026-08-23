<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\PlanTier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UpgradeController extends Controller
{
    /**
     * Display the 4-tier pricing & plan comparison matrix.
     */
    public function show(Request $request, Couple $couple): View
    {
        $tiers = PlanTier::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($tiers->isEmpty()) {
            foreach (PlanTier::defaultDefinitions() as $tierData) {
                PlanTier::create($tierData);
            }
            $tiers = PlanTier::where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        $currentTier = $couple->tierSetting();

        return view('couple.upgrade.index', compact('couple', 'tiers', 'currentTier'));
    }

    /**
     * Process subscription plan upgrade/change.
     */
    public function upgrade(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:free,bronze,silver,gold'],
            'show_watermark' => ['nullable', 'boolean'],
        ]);

        $newTier = PlanTier::getFor($validated['plan']);

        $updateData = [
            'plan' => $validated['plan'],
        ];

        // If tier allows removing watermark, apply watermark toggle choice
        if ($newTier->can_remove_watermark && $request->has('show_watermark')) {
            $updateData['show_watermark'] = $request->boolean('show_watermark');
        }

        $couple->update($updateData);

        return redirect()->route('couple.upgrade.show', $couple)
            ->with('success', "Selamat! Paket akun berhasil diperbarui ke '{$newTier->name}'. Seluruh fitur dan kuota baru siap digunakan.");
    }
}
