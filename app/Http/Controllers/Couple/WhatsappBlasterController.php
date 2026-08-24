<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Guest;
use App\Services\WahaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhatsappBlasterController extends Controller
{
    /**
     * Display the WhatsApp Blaster & Broadcast runner interface.
     */
    public function index(Request $request, Couple $couple): View|RedirectResponse
    {
        if (! $couple->canUseWhatsappBlaster()) {
            return redirect()->route('couple.guests.index', $couple)
                ->with('error', 'Fitur WhatsApp Broadcast Blaster hanya tersedia pada Paket Silver dan Gold VIP. Silakan upgrade paket akun Anda.')
                ->with('show_upsell', [
                    'title' => '📱 WhatsApp Broadcast Blaster',
                    'message' => 'Fitur kirim undangan WhatsApp massal dengan antrean otomatis dan template kustom tersedia mulai dari <strong>Paket Silver (Rp 99.000)</strong> dan <strong>Gold VIP</strong>.',
                    'icon' => '📱',
                    'plan' => 'silver',
                ]);
        }

        $query = $couple->guests()->orderBy('name');

        // Filter: Category
        if ($request->filled('category') && in_array($request->get('category'), ['regular', 'vip', 'family', 'close_friends'], true)) {
            $query->where('category', $request->get('category'));
        }

        // Filter: RSVP Status
        if ($request->filled('rsvp') && in_array($request->get('rsvp'), ['pending', 'attending', 'declined'], true)) {
            $query->where('rsvp_status', $request->get('rsvp'));
        }

        // Filter: WhatsApp Send Status (default to 'unsent' for convenience if not specified)
        $waStatus = $request->get('wa_status', 'unsent');
        if ($waStatus === 'unsent') {
            $query->where(function ($q) {
                $q->where('whatsapp_send_status', 'unsent')
                    ->orWhereNull('whatsapp_send_status');
            })->whereNull('whatsapp_sent_at');
        } elseif ($waStatus === 'sent') {
            $query->where(function ($q) {
                $q->where('whatsapp_send_status', 'sent')
                    ->orWhereNotNull('whatsapp_sent_at');
            });
        }

        // Specific pre-selected guest IDs (e.g. from table checkboxes)
        if ($request->filled('selected')) {
            $selectedIds = array_filter(explode(',', (string) $request->get('selected')), fn ($id) => is_numeric($id));
            if (! empty($selectedIds)) {
                $query->whereIn('id', $selectedIds);
            }
        }

        // Search query
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('table_number', 'like', "%{$search}%");
            });
        }

        $totalMatching = (clone $query)->count();
        $batchLimit = $couple->whatsapp_blast_batch_limit;
        $isCapped = $batchLimit !== null && $totalMatching > $batchLimit;

        if ($batchLimit !== null) {
            $query->limit($batchLimit);
        }

        $guests = $query->get();

        $stats = [
            'total_all' => $couple->guests()->count(),
            'total_sent' => $couple->totalGuestsWhatsappSent(),
            'total_unsent' => $couple->totalGuestsWhatsappUnsent(),
            'queue_count' => $guests->count(),
            'total_matching' => $totalMatching,
            'batch_limit' => $batchLimit,
            'is_capped' => $isCapped,
        ];

        // Format queue data for JavaScript runner
        $queueData = $guests->map(function (Guest $guest) {
            return [
                'id' => $guest->id,
                'name' => $guest->name,
                'phone' => $guest->phone ?: '',
                'category' => $guest->category,
                'category_label' => $guest->category_label,
                'category_badge_class' => $guest->category_badge_class,
                'table_number' => $guest->table_number ?: '-',
                'party_size' => $guest->party_size,
                'rsvp_status' => $guest->rsvp_status,
                'whatsapp_message' => $guest->whatsapp_message,
                'whatsapp_link' => $guest->whatsapp_link,
                'is_sent' => $guest->isWhatsappSent(),
                'sent_at_formatted' => $guest->whatsapp_sent_formatted,
            ];
        });

        $currentTemplate = $couple->whatsapp_template ?: Couple::getDefaultWhatsappTemplate();
        $isWahaConfigured = ! empty(config('services.waha.base_url', env('WAHA_BASE_URL')));

        return view('couple.whatsapp-blaster', compact(
            'couple',
            'guests',
            'stats',
            'queueData',
            'currentTemplate',
            'waStatus',
            'isWahaConfigured'
        ));
    }

    /**
     * Start a WAHA session for this couple and retrieve initial QR code.
     */
    public function wahaStart(Request $request, Couple $couple, WahaService $waha): JsonResponse
    {
        abort_unless($couple->canUseWhatsappBlaster(), 403, 'Akses WAHA dibatasi untuk paket Silver dan Gold.');

        $sessionName = $couple->waha_session_name;
        $startResult = $waha->startSession($sessionName);
        $session = $waha->getSession($sessionName);
        $qr = $waha->getQrCode($sessionName);

        return response()->json([
            'success' => true,
            'session_name' => $sessionName,
            'status' => $session['status'] ?? 'SCAN_QR_CODE',
            'me' => $session['me'] ?? null,
            'qr' => $qr,
            'message' => $startResult['message'] ?? null,
        ]);
    }

    /**
     * Check the current WAHA session status for this couple.
     */
    public function wahaStatus(Request $request, Couple $couple, WahaService $waha): JsonResponse
    {
        abort_unless($couple->canUseWhatsappBlaster(), 403, 'Akses WAHA dibatasi untuk paket Silver dan Gold.');

        $sessionName = $couple->waha_session_name;
        $session = $waha->getSession($sessionName);
        $status = $session['status'] ?? 'STOPPED';

        $qr = null;
        if (in_array($status, ['SCAN_QR_CODE', 'STARTING', 'INITIALIZING'], true)) {
            $qr = $waha->getQrCode($sessionName);
            if (empty($qr) && $status === 'SCAN_QR_CODE') {
                $waha->restartSession($sessionName);
                $qr = $waha->getQrCode($sessionName);
            }
        }

        return response()->json([
            'success' => true,
            'session_name' => $sessionName,
            'status' => $status,
            'me' => $session['me'] ?? null,
            'qr' => $qr,
        ]);
    }

    /**
     * Stop and logout the WAHA session for this couple.
     */
    public function wahaLogout(Request $request, Couple $couple, WahaService $waha): JsonResponse
    {
        abort_unless($couple->canUseWhatsappBlaster(), 403, 'Akses WAHA dibatasi untuk paket Silver dan Gold.');

        $sessionName = $couple->waha_session_name;
        $loggedOut = $waha->logoutSession($sessionName);

        return response()->json([
            'success' => true,
            'message' => 'Sesi WhatsApp berhasil diputuskan (Logged Out).',
            'status' => 'STOPPED',
        ]);
    }

    /**
     * Send a WhatsApp message to a single guest via WAHA API.
     */
    public function wahaSendSingle(Request $request, Couple $couple, Guest $guest, WahaService $waha): JsonResponse
    {
        abort_unless($couple->canUseWhatsappBlaster(), 403, 'Akses WAHA dibatasi untuk paket Silver dan Gold.');
        abort_unless($guest->couple_id === $couple->id, 404);

        if (empty($guest->phone)) {
            return response()->json([
                'success' => false,
                'message' => 'Tamu ini tidak memiliki nomor WhatsApp.',
                'guest_id' => $guest->id,
            ], 422);
        }

        $sessionName = $couple->waha_session_name;
        $message = $guest->whatsapp_message;

        $result = $waha->sendText($sessionName, $guest->phone, $message);

        if ($result['success']) {
            $guest->markWhatsappSent();

            return response()->json([
                'success' => true,
                'guest_id' => $guest->id,
                'message_id' => $result['message_id'],
                'whatsapp_send_status' => $guest->whatsapp_send_status,
                'whatsapp_sent_formatted' => $guest->whatsapp_sent_formatted,
                'total_sent' => $couple->totalGuestsWhatsappSent(),
                'total_unsent' => $couple->totalGuestsWhatsappUnsent(),
            ]);
        }

        return response()->json([
            'success' => false,
            'guest_id' => $guest->id,
            'error' => $result['error'] ?? 'Gagal mengirim pesan via WAHA.',
        ], 500);
    }

    /**
     * Mark a single guest as sent via AJAX.
     */
    public function markSent(Request $request, Couple $couple, Guest $guest): JsonResponse
    {
        abort_unless($guest->couple_id === $couple->id, 404);

        $guest->markWhatsappSent();

        return response()->json([
            'success' => true,
            'guest_id' => $guest->id,
            'whatsapp_send_status' => $guest->whatsapp_send_status,
            'whatsapp_sent_formatted' => $guest->whatsapp_sent_formatted,
            'whatsapp_status_label' => $guest->whatsapp_status_label,
            'total_sent' => $couple->totalGuestsWhatsappSent(),
            'total_unsent' => $couple->totalGuestsWhatsappUnsent(),
        ]);
    }

    /**
     * Reset a guest's WhatsApp status to unsent via AJAX.
     */
    public function markUnsent(Request $request, Couple $couple, Guest $guest): JsonResponse
    {
        abort_unless($guest->couple_id === $couple->id, 404);

        $guest->markWhatsappUnsent();

        return response()->json([
            'success' => true,
            'guest_id' => $guest->id,
            'whatsapp_send_status' => $guest->whatsapp_send_status,
            'total_sent' => $couple->totalGuestsWhatsappSent(),
            'total_unsent' => $couple->totalGuestsWhatsappUnsent(),
        ]);
    }

    /**
     * Process bulk action on selected guests (mark sent, mark unsent, or delete).
     */
    public function bulkAction(Request $request, Couple $couple): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', 'in:mark_sent,mark_unsent,delete'],
            'guest_ids' => ['required', 'array'],
            'guest_ids.*' => ['integer'],
        ]);

        $query = $couple->guests()->whereIn('id', $validated['guest_ids']);
        $count = $query->count();

        switch ($validated['action']) {
            case 'mark_sent':
                $query->update([
                    'whatsapp_sent_at' => now(),
                    'whatsapp_send_status' => 'sent',
                ]);
                $message = "{$count} tamu berhasil ditandai sudah dikirim via WhatsApp.";
                break;

            case 'mark_unsent':
                $query->update([
                    'whatsapp_sent_at' => null,
                    'whatsapp_send_status' => 'unsent',
                ]);
                $message = "{$count} tamu berhasil direset status pengiriman WhatsApp-nya.";
                break;

            case 'delete':
                $query->delete();
                $message = "{$count} tamu terpilih berhasil dihapus.";
                break;
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'count' => $count,
                'total_sent' => $couple->totalGuestsWhatsappSent(),
                'total_unsent' => $couple->totalGuestsWhatsappUnsent(),
            ]);
        }

        return back()->with('success', $message);
    }
}
