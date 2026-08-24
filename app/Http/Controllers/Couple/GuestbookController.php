<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\GuestbookMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestbookController extends Controller
{
    /**
     * Display listing of guestbook messages for the authenticated couple.
     */
    public function index(Request $request, Couple $couple): View
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $query = $couple->allGuestbookMessages();

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($status === 'approved') {
            $query->where('is_approved', true);
        } elseif ($status === 'pending') {
            $query->where('is_approved', false);
        }

        $messages = $query->latest()->paginate(20)->withQueryString();

        $totalCount = $couple->allGuestbookMessages()->count();
        $approvedCount = $couple->allGuestbookMessages()->where('is_approved', true)->count();
        $hiddenCount = $couple->allGuestbookMessages()->where('is_approved', false)->count();

        return view('couple.guestbook.index', compact(
            'couple',
            'messages',
            'search',
            'status',
            'totalCount',
            'approvedCount',
            'hiddenCount'
        ));
    }

    /**
     * Toggle approval / visibility status of a guestbook message.
     */
    public function toggleApproval(Couple $couple, GuestbookMessage $guestbookMessage): RedirectResponse
    {
        abort_unless($guestbookMessage->couple_id === $couple->id, 404);

        $guestbookMessage->update([
            'is_approved' => ! $guestbookMessage->is_approved,
        ]);

        $status = $guestbookMessage->is_approved ? 'ditampilkan kembali di undangan' : 'disembunyikan dari undangan';

        return redirect()->route('couple.guestbook.index', $couple)->with('success', "Ucapan dari {$guestbookMessage->guest_name} berhasil {$status}.");
    }

    /**
     * Delete a guestbook message.
     */
    public function destroy(Couple $couple, GuestbookMessage $guestbookMessage): RedirectResponse
    {
        abort_unless($guestbookMessage->couple_id === $couple->id, 404);

        $guestName = $guestbookMessage->guest_name;
        $guestbookMessage->delete();

        return redirect()->route('couple.guestbook.index', $couple)->with('success', "Ucapan doa restu dari {$guestName} berhasil dihapus.");
    }
}
