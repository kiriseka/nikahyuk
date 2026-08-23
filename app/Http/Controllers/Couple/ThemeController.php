<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ThemeController extends Controller
{
    /**
     * Show the theme/template picker.
     */
    public function edit(Request $request, Couple $couple): View
    {
        $templates = Template::where('is_active', true)->get();
        $couple->load('theme', 'template');

        return view('couple.theme', compact('couple', 'templates'));
    }

    /**
     * Update the couple's chosen template and color/font settings.
     */
    public function update(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'template_id' => ['required', 'exists:templates,id'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'secondary_color' => ['nullable', 'string', 'max:20'],
            'accent_color' => ['nullable', 'string', 'max:20'],
            'font_family' => ['nullable', 'string', 'max:100'],
        ]);

        $template = Template::findOrFail($validated['template_id']);

        if (! $couple->canUseTemplate($template)) {
            return redirect()->route('couple.theme.edit', $couple)
                ->with('error', "Tema '{$template->name}' ({$template->tier_label}) terkunci pada Paket {$couple->plan_label}. Silakan upgrade paket akun Anda untuk menggunakan tema ini.");
        }

        $couple->update(['template_id' => $validated['template_id']]);

        $couple->theme()->updateOrCreate(
            ['couple_id' => $couple->id],
            [
                'template_id' => $validated['template_id'],
                'primary_color' => $validated['primary_color'] ?? '#c9a87c',
                'secondary_color' => $validated['secondary_color'] ?? '#f5f0ea',
                'accent_color' => $validated['accent_color'] ?? '#8b6f47',
                'font_family' => $validated['font_family'] ?? 'Cormorant Garamond',
            ]
        );

        return redirect()->route('couple.theme.edit', $couple)
            ->with('success', 'Tema berhasil diperbarui.');
    }
}
