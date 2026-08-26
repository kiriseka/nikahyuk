<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CalendarController extends Controller
{
    /**
     * Download a single event as an .ics (iCalendar) file.
     */
    public function downloadEventIcs(Couple $couple, Event $event): Response
    {
        abort_unless($couple->canUseCalendarSync(), 403, 'Fitur Sinkronisasi Kalender tidak aktif pada paket undangan ini.');
        abort_unless($event->couple_id === $couple->id, 404);

        $vevent = $event->toIcsEventString();
        $icsContent = $this->wrapInVcalendar([$vevent], "Pernikahan {$couple->full_name}");
        $filename = Str::slug($event->title.'-'.$couple->slug).'.ics';

        return response($icsContent, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Download all visible events for a couple/guest as a combined .ics file.
     */
    public function downloadAllIcs(Request $request, Couple $couple): Response
    {
        abort_unless($couple->canUseCalendarSync(), 403, 'Fitur Sinkronisasi Kalender tidak aktif pada paket undangan ini.');

        $guest = null;
        if ($request->filled('t')) {
            $guest = $couple->guests()->where('unique_token', $request->get('t'))->first();
        } elseif ($request->filled('to')) {
            $guest = $couple->guests()->where('name', $request->get('to'))->first();
        }

        $events = $couple->getEventsForGuest($guest);

        $vevents = [];
        foreach ($events as $event) {
            $vevents[] = $event->toIcsEventString();
        }

        $calName = "Pernikahan {$couple->full_name}";
        $icsContent = $this->wrapInVcalendar($vevents, $calName);
        $filename = Str::slug('jadwal-pernikahan-'.$couple->slug).'.ics';

        return response($icsContent, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Wrap VEVENT strings in a standard RFC 5545 VCALENDAR container.
     *
     * @param  array<int, string>  $vevents
     */
    protected function wrapInVcalendar(array $vevents, string $calName): string
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//TemanHidup//Undangan Digital//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:'.Event::escapeIcsText($calName),
            'X-WR-TIMEZONE:Asia/Jakarta',
        ];

        foreach ($vevents as $vevent) {
            $lines[] = $vevent;
        }

        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines)."\r\n";
    }
}
