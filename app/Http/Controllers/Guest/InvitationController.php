<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvitationController extends Controller
{
    /**
     * Display the public wedding invitation for the given couple.
     */
    public function show(Request $request, Couple $couple): View
    {
        if (! $couple->isSubscriptionActive()) {
            return view('guest.expired', compact('couple'));
        }

        $couple->load([
            'template',
            'theme',
            'events',
            'galleryPhotos',
            'giftAccounts',
            'guestbookMessages',
        ]);

        $guestName = $request->query('to', '');
        $templateSlug = $couple->template?->slug ?? 'elegant';

        return view("guest.templates.{$templateSlug}.show", [
            'couple' => $couple,
            'guestName' => $guestName,
        ]);
    }
}
