<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhatsappTemplateController extends Controller
{
    /**
     * Show the WhatsApp invitation message template editor.
     */
    public function edit(Request $request, Couple $couple): View
    {
        $currentTemplate = $couple->whatsapp_template ?: Couple::getDefaultWhatsappTemplate();
        $defaultTemplate = Couple::getDefaultWhatsappTemplate();

        $availableTags = [
            '{guest-name}' => 'Nama Tamu Undangan (misal: Budi Santoso & Keluarga)',
            '{bride-name}' => 'Nama Pengantin Wanita (misal: '.$couple->bride_name.')',
            '{groom-name}' => 'Nama Pengantin Pria (misal: '.$couple->groom_name.')',
            '{couple-name}' => 'Nama Kedua Mempelai (misal: '.$couple->bride_name.' & '.$couple->groom_name.')',
            '{date}' => 'Hari & Tanggal Pernikahan (misal: '.($couple->wedding_date ? $couple->wedding_date->translatedFormat('l, d F Y') : 'Sabtu, 20 Juni 2026').')',
            '{venue}' => 'Nama Lokasi / Alamat Acara (misal: '.($couple->venue_name ?: 'Grand Ballroom').')',
            '{link}' => 'Link URL Undangan Digital Tamu',
        ];

        // Sample preview using first guest or placeholder
        $sampleGuest = $couple->guests()->first();
        $samplePreview = $couple->renderWhatsappMessage($sampleGuest, $currentTemplate);

        return view('couple.whatsapp-template', compact('couple', 'currentTemplate', 'defaultTemplate', 'availableTags', 'samplePreview'));
    }

    /**
     * Update the WhatsApp template.
     */
    public function update(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canUseWhatsappBlaster()) {
            return redirect()->route('couple.whatsapp.edit', $couple)
                ->with('error', 'Fitur kustomisasi template WhatsApp hanya tersedia pada Paket Silver dan Gold VIP. Silakan upgrade paket akun Anda.')
                ->with('show_upsell', [
                    'title' => '📱 WhatsApp Blaster Helper',
                    'message' => 'Fitur kustomisasi template pesan WhatsApp untuk broadcast undangan secara personal tersedia mulai dari <strong>Paket Silver (Rp 99.000)</strong> dan <strong>Gold VIP</strong>.',
                    'icon' => '📱',
                    'plan' => 'silver',
                ]);
        }

        $validated = $request->validate([
            'whatsapp_template' => ['required', 'string', 'max:5000'],
        ]);

        $couple->update([
            'whatsapp_template' => $validated['whatsapp_template'],
        ]);

        return redirect()->route('couple.whatsapp.edit', $couple)
            ->with('success', 'Template pesan WhatsApp berhasil disimpan.');
    }

    /**
     * Reset the template to system default.
     */
    public function reset(Request $request, Couple $couple): RedirectResponse
    {
        $couple->update([
            'whatsapp_template' => null,
        ]);

        return redirect()->route('couple.whatsapp.edit', $couple)
            ->with('success', 'Template pesan WhatsApp berhasil direset ke standar.');
    }
}
