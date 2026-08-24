<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the couple's main dashboard overview.
     */
    public function index(Request $request, Couple $couple): View
    {
        $couple->load(['events', 'galleryPhotos', 'giftAccounts', 'guests', 'theme', 'template']);

        $stats = [
            'totalGuests' => $couple->guests()->count(),
            'attendingGuests' => $couple->guests()->where('rsvp_status', 'attending')->sum('party_size'),
            'pendingGuests' => $couple->guests()->where('rsvp_status', 'pending')->count(),
            'declinedGuests' => $couple->guests()->where('rsvp_status', 'declined')->count(),
            'totalMessages' => $couple->allGuestbookMessages()->count(),
        ];

        return view('couple.dashboard', compact('couple', 'stats'));
    }
}
