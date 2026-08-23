<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_events_list_page(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
        ]);

        $event = Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Akad Nikah Utama',
        ]);

        $response = $this->actingAs($user)->get(route('couple.events.index', $couple));

        $response->assertOk();
        $response->assertSee('Jadwal Rangkaian Acara');
        $response->assertSee('Akad Nikah Utama');
    }

    public function test_couple_can_view_create_event_form(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'wedding_date' => '2026-11-20',
            'venue_name' => 'Hotel Mulia Senayan',
        ]);

        $response = $this->actingAs($user)->get(route('couple.events.create', $couple));

        $response->assertOk();
        $response->assertSee('Tambah Acara Baru');
        $response->assertSee('Hotel Mulia Senayan');
    }

    public function test_couple_can_create_new_event(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->post(route('couple.events.store', $couple), [
            'title' => 'Resepsi Malam Pernikahan',
            'start_time' => '2026-11-20T19:00',
            'end_time' => '2026-11-20T21:30',
            'location' => 'Grand Ballroom Lantai 3',
            'description' => 'Dress code: Batik / Formal',
        ]);

        $response->assertRedirect(route('couple.events.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('events', [
            'couple_id' => $couple->id,
            'title' => 'Resepsi Malam Pernikahan',
            'location' => 'Grand Ballroom Lantai 3',
            'description' => 'Dress code: Batik / Formal',
        ]);
    }

    public function test_couple_can_update_event(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        $event = Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Judul Acara Lama',
        ]);

        $response = $this->actingAs($user)->put(route('couple.events.update', [$couple, $event]), [
            'title' => 'Judul Acara Baru Diperbarui',
            'start_time' => '2026-11-20T10:00',
            'end_time' => '2026-11-20T12:00',
            'location' => 'Masjid Raya',
            'description' => 'Hanya keluarga inti',
        ]);

        $response->assertRedirect(route('couple.events.index', $couple));
        $response->assertSessionHas('success');

        $event->refresh();
        $this->assertSame('Judul Acara Baru Diperbarui', $event->title);
        $this->assertSame('Masjid Raya', $event->location);
    }

    public function test_couple_can_delete_event(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        $event = Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Acara yang akan dihapus',
        ]);

        $response = $this->actingAs($user)->delete(route('couple.events.destroy', [$couple, $event]));

        $response->assertRedirect(route('couple.events.index', $couple));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_couple_cannot_manage_other_couple_events(): void
    {
        $user1 = User::factory()->couple()->create();
        $couple1 = Couple::factory()->create(['user_id' => $user1->id]);

        $user2 = User::factory()->couple()->create();
        $couple2 = Couple::factory()->create(['user_id' => $user2->id]);

        $event2 = Event::factory()->create(['couple_id' => $couple2->id]);

        $response = $this->actingAs($user1)->get(route('couple.events.edit', [$couple1, $event2]));
        $response->assertNotFound();
    }
}
