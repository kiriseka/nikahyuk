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
            'loveStories',
        ]);

        $guest = null;
        if ($request->filled('t')) {
            $guest = $couple->guests()->where('unique_token', $request->query('t'))->first();
        }

        if (! $guest && $request->filled('to')) {
            $guest = $couple->guests()->where('name', $request->query('to'))->first();
        }

        $guestName = $guest ? $guest->name : $request->query('to', '');
        $templateSlug = $couple->template?->slug ?? 'elegant';

        // Filter events visible for this guest's category and override relation
        $events = $couple->getEventsForGuest($guest);
        $couple->setRelation('events', $events);

        return view("guest.templates.{$templateSlug}.show", [
            'couple' => $couple,
            'guest' => $guest,
            'guestName' => $guestName,
            'events' => $events,
        ]);
    }
}
