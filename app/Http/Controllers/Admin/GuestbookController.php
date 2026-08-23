<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\GuestbookMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestbookController extends Controller
{
    /**
     * Display a listing of guestbook messages across all couples.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $coupleId = $request->query('couple_id');
        $status = $request->query('status');

        $query = GuestbookMessage::with('couple');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if (! empty($coupleId)) {
            $query->where('couple_id', $coupleId);
        }

        if ($status === 'approved') {
            $query->where('is_approved', true);
        } elseif ($status === 'pending') {
            $query->where('is_approved', false);
        }

        $messages = $query->latest()->paginate(20)->withQueryString();
        $couples = Couple::orderBy('bride_name')->get(['id', 'bride_name', 'groom_name', 'slug']);

        return view('admin.guestbook.index', compact('messages', 'couples', 'search', 'coupleId', 'status'));
    }

    /**
     * Toggle approval status of a guestbook message.
     */
    public function toggleApproval(GuestbookMessage $guestbook): RedirectResponse
    {
        $guestbook->update([
            'is_approved' => ! $guestbook->is_approved,
        ]);

        $status = $guestbook->is_approved ? 'disetujui' : 'disembunyikan';

        return back()->with('success', "Ucapan dari {$guestbook->guest_name} berhasil {$status}.");
    }

    /**
     * Delete a guestbook message.
     */
    public function destroy(GuestbookMessage $guestbook): RedirectResponse
    {
        $guestName = $guestbook->guest_name;
        $guestbook->delete();

        return back()->with('success', "Ucapan dari {$guestName} berhasil dihapus.");
    }
}
