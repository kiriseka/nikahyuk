<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the couple's main dashboard overview.
     */
    public function index(Request $request, Couple $couple): View|RedirectResponse
    {
        if (! $couple->is_onboarded && ! $request->has('skip_onboarding')) {
            return redirect()->route('couple.onboarding', $couple);
        }

        $couple->load(['events', 'galleryPhotos', 'giftAccounts', 'guests', 'theme', 'template']);

        $stats = [
            'totalGuests' => $couple->guests()->count(),
            'attendingGuests' => $couple->guests()->where('rsvp_status', 'attending')->sum('party_size'),
            'pendingGuests' => $couple->guests()->where('rsvp_status', 'pending')->count(),
            'declinedGuests' => $couple->guests()->where('rsvp_status', 'declined')->count(),
            'totalMessages' => $couple->allGuestbookMessages()->count(),
        ];

        $setupSteps = [
            [
                'id' => 'theme',
                'step_number' => 1,
                'title' => 'Pilih Desain & Tema',
                'desc' => 'Tentukan template undangan dan warna aksen pernikahan.',
                'route' => route('couple.theme.edit', $couple),
                'action_label' => 'Atur Tema',
                'is_completed' => ! empty($couple->template_id),
                'icon' => '🎨',
            ],
            [
                'id' => 'profile',
                'step_number' => 2,
                'title' => 'Data Pengantin & Jadwal Acara',
                'desc' => 'Isi profil mempelai, waktu akad & resepsi, serta peta lokasi.',
                'route' => route('couple.invitation-settings.edit', $couple),
                'action_label' => 'Isi Data & Acara',
                'is_completed' => ! empty($couple->wedding_date) && $couple->events->isNotEmpty(),
                'icon' => '📅',
            ],
            [
                'id' => 'gallery',
                'step_number' => 3,
                'title' => 'Unggah Galeri & Foto Sampul',
                'desc' => 'Upload foto prewedding atau foto berdua mempelai.',
                'route' => route('couple.gallery.index', $couple),
                'action_label' => 'Upload Foto',
                'is_completed' => $couple->galleryPhotos->isNotEmpty() || ! empty($couple->couple_photo),
                'icon' => '📸',
            ],
            [
                'id' => 'gift',
                'step_number' => 4,
                'title' => 'Rekening & Amplop Digital',
                'desc' => 'Sediakan nomor rekening/e-wallet untuk kado dari tamu.',
                'route' => route('couple.gift-accounts.index', $couple),
                'action_label' => 'Atur Rekening',
                'is_completed' => $couple->giftAccounts->isNotEmpty(),
                'icon' => '💳',
            ],
            [
                'id' => 'guests',
                'step_number' => 5,
                'title' => 'Input Tamu & Sebar Undangan',
                'desc' => 'Buat link personal tamu dan kirim broadcast via WhatsApp.',
                'route' => route('couple.guests.index', $couple),
                'action_label' => 'Kelola Tamu',
                'is_completed' => $couple->guests->isNotEmpty(),
                'icon' => '💌',
            ],
        ];

        $completedStepsCount = collect($setupSteps)->where('is_completed', true)->count();
        $totalStepsCount = count($setupSteps);
        $completionPercentage = (int) round(($completedStepsCount / $totalStepsCount) * 100);

        return view('couple.dashboard', compact(
            'couple',
            'stats',
            'setupSteps',
            'completedStepsCount',
            'totalStepsCount',
            'completionPercentage'
        ));
    }
}
