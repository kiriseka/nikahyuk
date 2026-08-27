<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BrandSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandSettingController extends Controller
{
    /**
     * Display the brand & contact information edit form.
     */
    public function edit(): View
    {
        $setting = BrandSetting::current();

        return view('admin.brand-settings.edit', compact('setting'));
    }

    /**
     * Update brand and contact information in database.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:100'],
            'tagline' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'whatsapp_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:500'],
            'operating_hours' => ['required', 'string', 'max:150'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'tiktok_url' => ['nullable', 'string', 'max:255'],
            'website_url' => ['required', 'string', 'max:255'],
        ]);

        $setting = BrandSetting::current();
        $setting->update($validated);

        return redirect()->route('admin.brand-settings.edit')
            ->with('success', 'Informasi identitas brand, kontak, dan alamat operasional berhasil diperbarui.');
    }
}
