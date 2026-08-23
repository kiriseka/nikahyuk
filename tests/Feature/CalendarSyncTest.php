<?php

namespace Tests\Feature;

use App\Models\Couple;
use App\Models\Event;
use App\Models\Guest;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_calendar_url_generation_on_event_model(): void
    {
        $couple = Couple::factory()->create([
            'bride_name' => 'Adinda',
            'groom_name' => 'Bagus',
        ]);

        $event = Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Akad Nikah',
            'start_time' => Carbon::parse('2026-10-15 08:00:00', 'Asia/Jakarta'),
            'end_time' => Carbon::parse('2026-10-15 11:00:00', 'Asia/Jakarta'),
            'location' => 'Masjid Raya',
            'address' => 'Jl. Pahlawan No. 1',
        ]);

        $url = $event->google_calendar_url;

        $this->assertStringContainsString('https://calendar.google.com/calendar/render?', $url);
        $this->assertStringContainsString('Akad+Nikah', $url);
        $this->assertStringContainsString('Adinda+%26+Bagus', $url);
        $this->assertStringContainsString('Masjid+Raya', $url);
    }

    public function test_guest_can_download_single_event_ics_file(): void
    {
        $couple = Couple::factory()->create(['plan' => 'bronze']);
        $event = Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Resepsi Malam',
            'location' => 'Ballroom Hotel Mulia',
            'start_time' => now()->addDays(30),
        ]);

        $response = $this->get(route('calendar.event', [
            'couple' => $couple->slug,
            'event' => $event->id,
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/calendar; charset=utf-8');

        $content = $response->getContent();
        $this->assertStringContainsString('BEGIN:VCALENDAR', $content);
        $this->assertStringContainsString('BEGIN:VEVENT', $content);
        $this->assertStringContainsString('SUMMARY:Resepsi Malam', $content);
        $this->assertStringContainsString('LOCATION:Ballroom Hotel Mulia', $content);
        $this->assertStringContainsString('END:VEVENT', $content);
        $this->assertStringContainsString('END:VCALENDAR', $content);
    }

    public function test_guest_can_download_combined_all_events_ics_file(): void
    {
        $couple = Couple::factory()->create(['plan' => 'silver']);

        // 1. Public Event
        Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Acara Umum',
            'allowed_categories' => ['all'],
        ]);

        // 2. VIP Event
        Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Acara Khusus VIP',
            'allowed_categories' => ['vip'],
        ]);

        $vipGuest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'category' => 'vip',
        ]);

        $regularGuest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'category' => 'regular',
        ]);

        // VIP guest ICS includes both events
        $responseVip = $this->get(route('calendar.all', [
            'couple' => $couple->slug,
            't' => $vipGuest->unique_token,
        ]));
        $responseVip->assertOk();
        $vipIcs = $responseVip->getContent();
        $this->assertStringContainsString('SUMMARY:Acara Umum', $vipIcs);
        $this->assertStringContainsString('SUMMARY:Acara Khusus VIP', $vipIcs);

        // Regular guest ICS only includes public event
        $responseRegular = $this->get(route('calendar.all', [
            'couple' => $couple->slug,
            't' => $regularGuest->unique_token,
        ]));
        $responseRegular->assertOk();
        $regularIcs = $responseRegular->getContent();
        $this->assertStringContainsString('SUMMARY:Acara Umum', $regularIcs);
        $this->assertStringNotContainsString('SUMMARY:Acara Khusus VIP', $regularIcs);
    }
}
