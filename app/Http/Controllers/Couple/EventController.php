<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Show the list of events for the couple.
     */
    public function index(Request $request, Couple $couple): View
    {
        $events = $couple->events()->get();

        return view('couple.events.index', compact('couple', 'events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create(Request $request, Couple $couple): View|RedirectResponse
    {
        if (! $couple->canAddEvent()) {
            return redirect()->route('couple.events.index', $couple)
                ->with('error', "Kuota agenda acara untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->events_limit} acara). Silakan upgrade paket akun Anda untuk menambah sesi acara.")
                ->with('show_upsell', [
                    'title' => '💍 Kuota Sesi Acara Penuh',
                    'message' => "Kuota agenda acara untuk Paket {$couple->plan_label} telah mencapai batas maksimal ({$couple->events_limit} acara). Tingkatkan paket Anda untuk menambah sesi acara seperti Akad, Resepsi, atau Lamaran.",
                    'icon' => '💍',
                ]);
        }

        return view('couple.events.create', compact('couple'));
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canAddEvent()) {
            return redirect()->route('couple.events.index', $couple)
                ->with('error', "Kuota agenda acara untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->events_limit} acara). Silakan upgrade paket akun Anda untuk menambah sesi acara.")
                ->with('show_upsell', [
                    'title' => '💍 Kuota Sesi Acara Penuh',
                    'message' => "Kuota agenda acara untuk Paket {$couple->plan_label} telah mencapai batas maksimal ({$couple->events_limit} acara). Tingkatkan paket Anda untuk menambah sesi acara seperti Akad, Resepsi, atau Lamaran.",
                    'icon' => '💍',
                ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'start_time' => ['required', 'date'],
            'end_time' => ['nullable', 'date', 'after_or_equal:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'maps_url' => ['nullable', 'string', 'max:2000'],
            'allowed_categories' => ['nullable', 'array'],
            'allowed_categories.*' => ['string', 'in:all,regular,vip,family,close_friends'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'title.required' => 'Nama acara wajib diisi.',
            'start_time.required' => 'Waktu mulai acara wajib diisi.',
            'start_time.date' => 'Format waktu mulai tidak valid.',
            'end_time.date' => 'Format waktu selesai tidak valid.',
            'end_time.after_or_equal' => 'Waktu selesai harus sama atau setelah waktu mulai.',
        ]);

        if (! $couple->canUseSegmentation()) {
            $categories = $validated['allowed_categories'] ?? [];
            $hasSpecial = ! empty(array_diff($categories, ['all']));
            if ($hasSpecial) {
                return back()->withInput()->withErrors([
                    'allowed_categories' => 'Pembatasan sesi acara khusus (VIP, Keluarga, Sahabat) hanya tersedia untuk Paket Silver dan Gold VIP.',
                ])->with('show_upsell', [
                    'title' => '💍 Pengaturan Visibilitas Acara Terkunci',
                    'message' => 'Fitur pembatasan sesi acara untuk kategori tertentu (seperti hanya untuk Tamu VIP atau Keluarga) tersedia mulai dari <strong>Paket Silver (Rp 99.000)</strong> dan <strong>Gold VIP</strong>.',
                    'icon' => '💍',
                    'plan' => 'silver',
                ]);
            }
            $validated['allowed_categories'] = ['all'];
        } else {
            $validated['allowed_categories'] = empty($validated['allowed_categories']) ? ['all'] : array_values($validated['allowed_categories']);
        }

        $validated['sort_order'] = $validated['sort_order'] ?? (($couple->events()->max('sort_order') ?? 0) + 1);

        $couple->events()->create($validated);

        return redirect()->route('couple.events.index', $couple)
            ->with('success', 'Acara "'.$validated['title'].'" berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an event.
     */
    public function edit(Request $request, Couple $couple, Event $event): View
    {
        abort_unless($event->couple_id === $couple->id, 404);

        return view('couple.events.edit', compact('couple', 'event'));
    }

    /**
     * Update an existing event.
     */
    public function update(Request $request, Couple $couple, Event $event): RedirectResponse
    {
        abort_unless($event->couple_id === $couple->id, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'start_time' => ['required', 'date'],
            'end_time' => ['nullable', 'date', 'after_or_equal:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'maps_url' => ['nullable', 'string', 'max:2000'],
            'allowed_categories' => ['nullable', 'array'],
            'allowed_categories.*' => ['string', 'in:all,regular,vip,family,close_friends'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'title.required' => 'Nama acara wajib diisi.',
            'start_time.required' => 'Waktu mulai acara wajib diisi.',
            'start_time.date' => 'Format waktu mulai tidak valid.',
            'end_time.date' => 'Format waktu selesai tidak valid.',
            'end_time.after_or_equal' => 'Waktu selesai harus sama atau setelah waktu mulai.',
        ]);

        if (! $couple->canUseSegmentation()) {
            $categories = $validated['allowed_categories'] ?? [];
            $hasSpecial = ! empty(array_diff($categories, ['all']));
            if ($hasSpecial) {
                return back()->withInput()->withErrors([
                    'allowed_categories' => 'Pembatasan sesi acara khusus (VIP, Keluarga, Sahabat) hanya tersedia untuk Paket Silver dan Gold VIP.',
                ])->with('show_upsell', [
                    'title' => '💍 Pengaturan Visibilitas Acara Terkunci',
                    'message' => 'Fitur pembatasan sesi acara untuk kategori tertentu (seperti hanya untuk Tamu VIP atau Keluarga) tersedia mulai dari <strong>Paket Silver (Rp 99.000)</strong> dan <strong>Gold VIP</strong>.',
                    'icon' => '💍',
                    'plan' => 'silver',
                ]);
            }
            $validated['allowed_categories'] = ['all'];
        } else {
            $validated['allowed_categories'] = empty($validated['allowed_categories']) ? ['all'] : array_values($validated['allowed_categories']);
        }

        $event->update($validated);

        return redirect()->route('couple.events.index', $couple)
            ->with('success', 'Acara "'.$validated['title'].'" berhasil diperbarui.');
    }

    /**
     * Delete an event.
     */
    public function destroy(Request $request, Couple $couple, Event $event): RedirectResponse
    {
        abort_unless($event->couple_id === $couple->id, 404);

        $title = $event->title;
        $event->delete();

        return redirect()->route('couple.events.index', $couple)
            ->with('success', 'Acara "'.$title.'" berhasil dihapus.');
    }
}
