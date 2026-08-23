<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReceptionController extends Controller
{
    /**
     * Display live Reception & Check-in Dashboard for the couple.
     */
    public function index(Request $request, Couple $couple): View|RedirectResponse
    {
        if (! $couple->canUseQrCheckin()) {
            return redirect()->route('couple.dashboard', $couple)
                ->with('error', 'Fitur Buku Tamu Digital & QR Check-in hanya tersedia untuk Paket Silver dan Gold VIP. Silakan upgrade paket akun Anda.')
                ->with('show_upsell', [
                    'title' => '🎟️ Buku Tamu Digital & QR Scanner Terkunci',
                    'message' => 'Kelola kehadiran tamu di hari-H secara cepat & modern dengan QR Pass, Scanner kamera HP, serta pelacakan souvenir dan amplop fisik.',
                    'icon' => '🎟️',
                    'plan' => 'silver',
                ]);
        }

        $query = $couple->guests()->orderByDesc('checked_in_at')->orderBy('name');

        if ($request->filled('status')) {
            if ($request->input('status') === 'checked_in') {
                $query->where('checkin_status', 'checked_in');
            } elseif ($request->input('status') === 'pending') {
                $query->where('checkin_status', 'pending');
            }
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('table_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $guests = $query->paginate(25)->withQueryString();

        $totalGuests = $couple->guests()->count();
        $checkedInCount = $couple->totalGuestsCheckedIn();
        $actualPaxCount = $couple->totalActualPaxCheckedIn();
        $vipCount = $couple->guests()->where('category', 'vip')->count();
        $vipCheckedInCount = $couple->guests()->where('category', 'vip')->where('checkin_status', 'checked_in')->count();
        $souvenirsGiven = $couple->totalSouvenirsDistributed();
        $remainingSouvenirs = $couple->remainingSouvenirs();

        $recentCheckins = $couple->guests()
            ->where('checkin_status', 'checked_in')
            ->orderByDesc('checked_in_at')
            ->limit(8)
            ->get();

        return view('couple.reception.index', compact(
            'couple',
            'guests',
            'totalGuests',
            'checkedInCount',
            'actualPaxCount',
            'vipCount',
            'vipCheckedInCount',
            'souvenirsGiven',
            'remainingSouvenirs',
            'recentCheckins'
        ));
    }

    /**
     * Update reception settings (PIN, souvenir stock, tracking toggles).
     */
    public function updateSettings(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canUseQrCheckin()) {
            return redirect()->route('couple.dashboard', $couple)
                ->with('error', 'Fitur ini memerlukan Paket Silver atau Gold VIP.');
        }

        $validated = $request->validate([
            'reception_pin' => ['nullable', 'string', 'min:4', 'max:10'],
            'total_souvenirs_stocked' => ['required', 'integer', 'min:0', 'max:100000'],
            'enable_souvenir_tracking' => ['nullable'],
            'enable_physical_gift_tracking' => ['nullable'],
        ], [
            'reception_pin.min' => 'PIN Resepsionis minimal 4 karakter/angka.',
            'reception_pin.max' => 'PIN Resepsionis maksimal 10 karakter/angka.',
            'total_souvenirs_stocked.min' => 'Stok souvenir minimal 0.',
        ]);

        $couple->update([
            'reception_pin' => $validated['reception_pin'] ?: null,
            'total_souvenirs_stocked' => (int) $validated['total_souvenirs_stocked'],
            'enable_souvenir_tracking' => $request->boolean('enable_souvenir_tracking'),
            'enable_physical_gift_tracking' => $request->boolean('enable_physical_gift_tracking'),
        ]);

        return redirect()->route('couple.reception.index', $couple)
            ->with('success', 'Pengaturan meja resepsionis dan buku tamu berhasil disimpan.');
    }

    /**
     * Export attendance log & guestbook to CSV format.
     */
    public function export(Couple $couple): StreamedResponse|RedirectResponse
    {
        if (! $couple->canUseQrCheckin()) {
            return redirect()->route('couple.dashboard', $couple)
                ->with('error', 'Fitur ekspor buku tamu memerlukan Paket Silver atau Gold VIP.');
        }

        $fileName = 'buku-tamu-'.$couple->slug.'-'.now()->format('Y-m-d-His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $guests = $couple->guests()->orderBy('name')->get();

        $callback = function () use ($guests) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM for Excel compatibility
            fwrite($file, "\xEF\xBB\xBF");

            // Header row
            fputcsv($file, [
                'No',
                'Nama Tamu',
                'Nomor WhatsApp',
                'Kategori',
                'Nomor Meja',
                'Undangan (Pax)',
                'Status RSVP',
                'Status Check-in Hari-H',
                'Waktu Check-in',
                'Pax Hadir Aktual',
                'Petugas Meja',
                'Souvenir Diterima',
                'Amplop / Hadiah Fisik',
                'Catatan Hadiah',
                'Catatan Makanan / Alergi',
            ]);

            $no = 1;
            foreach ($guests as $guest) {
                fputcsv($file, [
                    $no++,
                    $guest->name,
                    $guest->phone ?: '-',
                    $guest->category_label,
                    $guest->table_number ?: '-',
                    $guest->party_size,
                    strtoupper($guest->rsvp_status),
                    $guest->isCheckedIn() ? 'HADIR (CHECKED IN)' : 'BELUM HADIR',
                    $guest->checked_in_at ? $guest->checked_in_at->translatedFormat('d M Y H:i') : '-',
                    $guest->actual_pax ?? ($guest->isCheckedIn() ? $guest->party_size : '-'),
                    $guest->checked_in_by ?: '-',
                    $guest->souvenir_claimed ? 'SUDAH' : 'BELUM',
                    $guest->physical_gift_received ? 'DITERIMA' : 'TIDAK',
                    $guest->physical_gift_note ?: '-',
                    $guest->dietary_notes ?: '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
