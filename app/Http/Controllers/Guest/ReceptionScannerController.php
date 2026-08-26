<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Guest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReceptionScannerController extends Controller
{
    /**
     * Check if the current user/session is authorized for reception access.
     */
    protected function isAuthorized(Request $request, Couple $couple): bool
    {
        // 1. Logged in Couple owner
        if (Auth::check() && Auth::id() === $couple->user_id) {
            return true;
        }

        // 2. Verified via Reception PIN session
        if ($request->session()->get("reception_auth_{$couple->id}") === true) {
            return true;
        }

        // 3. No PIN configured on couple
        if (empty($couple->reception_pin)) {
            return true;
        }

        return false;
    }

    /**
     * Show PIN Login for Receptionist on wedding day.
     */
    public function showAuth(Request $request, Couple $couple): View|RedirectResponse
    {
        abort_unless($couple->is_active, 404);

        if (! $couple->canUseQrCheckin()) {
            abort(403, 'Fitur QR Check-in & Scanner Hari-H tidak aktif pada paket undangan ini.');
        }

        if ($this->isAuthorized($request, $couple)) {
            return redirect()->route('reception.scanner', $couple);
        }

        return view('reception.auth', compact('couple'));
    }

    /**
     * Verify the 6-digit Reception PIN.
     */
    public function verifyPin(Request $request, Couple $couple): RedirectResponse
    {
        abort_unless($couple->is_active, 404);

        if (! $couple->canUseQrCheckin()) {
            abort(403, 'Fitur QR Check-in & Scanner Hari-H tidak aktif pada paket undangan ini.');
        }

        $validated = $request->validate([
            'pin' => ['required', 'string'],
            'station_name' => ['nullable', 'string', 'max:50'],
        ], [
            'pin.required' => 'Masukkan PIN Resepsionis.',
        ]);

        if (! empty($couple->reception_pin) && $validated['pin'] !== $couple->reception_pin) {
            return back()->withInput()->withErrors([
                'pin' => 'PIN Resepsionis yang Anda masukkan salah.',
            ]);
        }

        $stationName = ! empty($validated['station_name']) ? $validated['station_name'] : 'Meja Resepsionis';

        $request->session()->put("reception_auth_{$couple->id}", true);
        $request->session()->put("reception_station_{$couple->id}", $stationName);

        return redirect()->route('reception.scanner', $couple)
            ->with('success', "Selamat bertugas di {$stationName}!");
    }

    /**
     * Display the mobile-friendly on-site camera QR scanner.
     */
    public function showScanner(Request $request, Couple $couple): View|RedirectResponse
    {
        abort_unless($couple->is_active, 404);

        if (! $couple->canUseQrCheckin()) {
            abort(403, 'Fitur QR Check-in & Scanner Hari-H tidak aktif pada paket undangan ini.');
        }

        if (! $this->isAuthorized($request, $couple)) {
            return redirect()->route('reception.auth', $couple);
        }

        $stationName = $request->session()->get("reception_station_{$couple->id}", 'Meja Resepsionis');
        $totalGuests = $couple->guests()->count();
        $checkedInCount = $couple->totalGuestsCheckedIn();
        $remainingSouvenirs = $couple->remainingSouvenirs();

        return view('reception.scanner', compact('couple', 'stationName', 'totalGuests', 'checkedInCount', 'remainingSouvenirs'));
    }

    /**
     * Process a QR scan / check-in payload.
     */
    public function processCheckin(Request $request, Couple $couple): JsonResponse
    {
        abort_unless($couple->is_active, 404);

        if (! $couple->canUseQrCheckin()) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Fitur QR Check-in tidak aktif pada paket ini.',
            ], 403);
        }

        if (! $this->isAuthorized($request, $couple)) {
            return response()->json([
                'status' => 'UNAUTHORIZED',
                'message' => 'Sesi meja resepsionis telah berakhir. Silakan login kembali.',
            ], 401);
        }

        $validated = $request->validate([
            'qr_data' => ['required', 'string'],
            'actual_pax' => ['nullable', 'integer', 'min:1', 'max:20'],
            'souvenir_claimed' => ['nullable', 'boolean'],
            'physical_gift_received' => ['nullable', 'boolean'],
            'physical_gift_note' => ['nullable', 'string', 'max:255'],
            'force_recheckin' => ['nullable', 'boolean'],
        ]);

        $rawQr = trim($validated['qr_data']);
        $token = $this->extractTokenFromQr($rawQr, $couple);

        if (! $token) {
            return response()->json([
                'status' => 'NOT_FOUND',
                'message' => 'Format QR Code tidak valid atau bukan untuk acara ini.',
            ], 404);
        }

        $guest = $couple->guests()->where('unique_token', $token)->first();

        if (! $guest) {
            $guest = $couple->guests()->where('name', $token)->first();
        }

        if (! $guest) {
            return response()->json([
                'status' => 'NOT_FOUND',
                'message' => 'Data tamu dengan token/nama tersebut tidak ditemukan.',
            ], 404);
        }

        $stationName = $request->session()->get("reception_station_{$couple->id}", 'Meja Resepsionis');
        $isAlreadyCheckedIn = $guest->isCheckedIn();

        // If already checked in and force_recheckin is false, return warning
        if ($isAlreadyCheckedIn && empty($validated['force_recheckin'])) {
            return response()->json([
                'status' => 'ALREADY_CHECKED_IN',
                'message' => "Tamu ini SUDAH CHECK-IN sebelumnya pada pukul {$guest->checked_in_at?->translatedFormat('H:i')} WIB oleh {$guest->checked_in_by}.",
                'guest' => [
                    'id' => $guest->id,
                    'name' => $guest->name,
                    'category' => $guest->category,
                    'category_label' => $guest->category_label,
                    'table_number' => $guest->table_number ?: 'Tanpa Meja Khusus',
                    'party_size' => $guest->party_size,
                    'actual_pax' => $guest->actual_pax ?? $guest->party_size,
                    'checked_in_at' => $guest->checked_in_at?->translatedFormat('d M Y H:i:s'),
                    'checked_in_by' => $guest->checked_in_by,
                    'souvenir_claimed' => (bool) $guest->souvenir_claimed,
                    'physical_gift_received' => (bool) $guest->physical_gift_received,
                    'physical_gift_note' => $guest->physical_gift_note,
                    'custom_greeting' => $guest->custom_greeting,
                ],
                'stats' => [
                    'total_checked_in' => $couple->totalGuestsCheckedIn(),
                    'remaining_souvenirs' => $couple->remainingSouvenirs(),
                ],
            ]);
        }

        // Perform Check-in
        $souvenirClaimed = isset($validated['souvenir_claimed'])
            ? (bool) $validated['souvenir_claimed']
            : ($couple->enable_souvenir_tracking ? true : false);

        $guest->update([
            'checkin_status' => 'checked_in',
            'checked_in_at' => $guest->checked_in_at ?? now(),
            'checked_in_by' => $stationName,
            'actual_pax' => $validated['actual_pax'] ?? ($guest->actual_pax ?? $guest->party_size),
            'souvenir_claimed' => $souvenirClaimed,
            'souvenir_claimed_at' => $souvenirClaimed ? ($guest->souvenir_claimed_at ?? now()) : null,
            'physical_gift_received' => (bool) ($validated['physical_gift_received'] ?? false),
            'physical_gift_note' => $validated['physical_gift_note'] ?? null,
        ]);

        return response()->json([
            'status' => 'SUCCESS',
            'message' => "Check-in berhasil untuk {$guest->name}.",
            'guest' => [
                'id' => $guest->id,
                'name' => $guest->name,
                'category' => $guest->category,
                'category_label' => $guest->category_label,
                'table_number' => $guest->table_number ?: 'Tanpa Meja Khusus',
                'party_size' => $guest->party_size,
                'actual_pax' => $guest->actual_pax,
                'checked_in_at' => $guest->checked_in_at?->translatedFormat('d M Y H:i:s'),
                'checked_in_by' => $guest->checked_in_by,
                'souvenir_claimed' => (bool) $guest->souvenir_claimed,
                'physical_gift_received' => (bool) $guest->physical_gift_received,
                'physical_gift_note' => $guest->physical_gift_note,
                'custom_greeting' => $guest->custom_greeting,
            ],
            'stats' => [
                'total_checked_in' => $couple->totalGuestsCheckedIn(),
                'remaining_souvenirs' => $couple->remainingSouvenirs(),
            ],
        ]);
    }

    /**
     * Manual guest search for guests without smartphones.
     */
    public function manualSearch(Request $request, Couple $couple): JsonResponse
    {
        abort_unless($couple->is_active, 404);

        if (! $this->isAuthorized($request, $couple) || ! $couple->canUseQrCheckin()) {
            return response()->json(['guests' => []], 403);
        }

        $query = trim((string) $request->input('q'));

        if (strlen($query) < 2) {
            return response()->json(['guests' => []]);
        }

        $guests = $couple->guests()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('table_number', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%");
            })
            ->orderBy('name')
            ->limit(15)
            ->get()
            ->map(function (Guest $guest) {
                return [
                    'id' => $guest->id,
                    'name' => $guest->name,
                    'category_label' => $guest->category_label,
                    'category' => $guest->category,
                    'table_number' => $guest->table_number ?: '-',
                    'party_size' => $guest->party_size,
                    'is_checked_in' => $guest->isCheckedIn(),
                    'checked_in_at' => $guest->checked_in_at?->format('H:i'),
                    'qr_data' => $guest->qr_code_data,
                ];
            });

        return response()->json(['guests' => $guests]);
    }

    /**
     * Logout receptionist session.
     */
    public function logout(Request $request, Couple $couple): RedirectResponse
    {
        $request->session()->forget("reception_auth_{$couple->id}");
        $request->session()->forget("reception_station_{$couple->id}");

        return redirect()->route('reception.auth', $couple)
            ->with('success', 'Sesi meja resepsionis berhasil ditutup.');
    }

    /**
     * Extract token from raw scanned QR code text or URL.
     */
    protected function extractTokenFromQr(string $rawQr, Couple $couple): ?string
    {
        // 1. Format: TEMANHIDUP:CHECKIN:slug:token or legacy NIKAHYUK:CHECKIN:slug:token
        if (str_starts_with($rawQr, 'TEMANHIDUP:CHECKIN:') || str_starts_with($rawQr, 'NIKAHYUK:CHECKIN:')) {
            $parts = explode(':', $rawQr);
            if (count($parts) >= 4) {
                $qrSlug = $parts[2];
                $qrToken = $parts[3];
                if ($qrSlug === $couple->slug) {
                    return $qrToken;
                }
            }
        }

        // 2. URL Format: https://domain/slug/invite?t=token
        if (filter_var($rawQr, FILTER_VALIDATE_URL)) {
            $parsed = parse_url($rawQr);
            if (isset($parsed['query'])) {
                parse_str($parsed['query'], $queryParams);
                if (! empty($queryParams['t'])) {
                    return $queryParams['t'];
                }
            }
        }

        // 3. Raw 32-character Token
        if (preg_match('/^[a-zA-Z0-9]{32}$/', $rawQr)) {
            return $rawQr;
        }

        return null;
    }
}
