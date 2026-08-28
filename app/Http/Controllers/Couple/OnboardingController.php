<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    /**
     * Show the step-by-step onboarding wizard for newly registered couples.
     */
    public function show(Request $request, Couple $couple): View
    {
        $templates = Template::where('is_active', true)->get();
        $couple->load(['theme', 'template']);

        return view('couple.onboarding', compact('couple', 'templates'));
    }

    /**
     * Save onboarding profile information and redirect to dashboard.
     */
    public function save(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'bride_name' => ['required', 'string', 'max:255'],
            'bride_nickname' => ['nullable', 'string', 'max:100'],
            'groom_name' => ['required', 'string', 'max:255'],
            'groom_nickname' => ['nullable', 'string', 'max:100'],
            'wedding_date' => ['nullable', 'date'],
            'wedding_time' => ['nullable', 'string', 'max:20'],
            'timezone' => ['nullable', 'in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('couples', 'slug')->ignore($couple->id),
            ],
            'template_id' => ['nullable', 'exists:templates,id'],
        ], [
            'bride_name.required' => 'Nama mempelai wanita wajib diisi.',
            'groom_name.required' => 'Nama mempelai pria wajib diisi.',
            'slug.required' => 'Tautan / URL undangan wajib diisi.',
            'slug.unique' => 'Tautan / slug ini sudah digunakan. Silakan pilih tautan lain.',
            'slug.regex' => 'Format tautan hanya boleh menggunakan huruf kecil, angka, dan tanda minus (-).',
        ]);

        $newSlug = Str::slug($validated['slug']);
        $templateId = $validated['template_id'] ?? $couple->template_id;

        $couple->update([
            'bride_name' => $validated['bride_name'],
            'bride_nickname' => $validated['bride_nickname'] ?? null,
            'groom_name' => $validated['groom_name'],
            'groom_nickname' => $validated['groom_nickname'] ?? null,
            'wedding_date' => $validated['wedding_date'] ?? null,
            'wedding_time' => $validated['wedding_time'] ?? '08:00',
            'timezone' => $validated['timezone'] ?? 'Asia/Jakarta',
            'slug' => $newSlug,
            'template_id' => $templateId,
            'is_onboarded' => true,
        ]);

        if ($templateId) {
            $couple->theme()->updateOrCreate(
                ['couple_id' => $couple->id],
                ['template_id' => $templateId]
            );
        }

        return redirect()->route('couple.dashboard', ['couple' => $newSlug])
            ->with('success', 'Profil pernikahan Anda berhasil disimpan! Selamat datang di Dashboard TemanHidup.');
    }

    /**
     * Skip onboarding and jump straight to the couple dashboard.
     */
    public function skip(Request $request, Couple $couple): RedirectResponse
    {
        $couple->update(['is_onboarded' => true]);

        return redirect()->route('couple.dashboard', ['couple' => $couple->slug])
            ->with('info', 'Anda dapat melengkapi profil mempelai kapan saja melalui menu Pengaturan Undangan.');
    }
}
