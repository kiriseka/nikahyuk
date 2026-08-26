<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeddingTimeAndTimezoneTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_save_wedding_time_and_timezone(): void
    {
        $template = Template::factory()->create(['slug' => 'serenity-blossom', 'name' => 'Serenity Blossom']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
        ]);

        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => 'Siti Sarah',
            'groom_name' => 'Budi Santoso',
            'wedding_date' => '2026-11-24',
            'wedding_time' => '09:30',
            'timezone' => 'Asia/Makassar',
            'venue_name' => 'Grand Ballroom',
            'venue_address' => 'Jl. Pengayoman, Makassar',
        ]);

        $response->assertRedirect(route('couple.invitation-settings.edit', $couple));
        $this->assertDatabaseHas('couples', [
            'id' => $couple->id,
            'wedding_time' => '09:30',
            'timezone' => 'Asia/Makassar',
        ]);

        $couple->refresh();
        $this->assertSame('2026-11-24', $couple->wedding_date?->format('Y-m-d'));
        $this->assertSame('09:30', $couple->wedding_time);
        $this->assertSame('Asia/Makassar', $couple->timezone);
        $this->assertSame('WITA (UTC+8)', $couple->timezone_label);
        $this->assertSame('09:30 WITA', $couple->formatted_wedding_time);
        $this->assertSame('2026-11-24T09:30:00+08:00', $couple->countdown_target_iso);
    }

    public function test_countdown_target_iso_generates_accurate_offsets_for_all_indonesian_timezones(): void
    {
        $coupleWib = Couple::factory()->create([
            'wedding_date' => '2026-11-24',
            'wedding_time' => '08:00',
            'timezone' => 'Asia/Jakarta',
        ]);
        $this->assertSame('2026-11-24T08:00:00+07:00', $coupleWib->countdown_target_iso);

        $coupleWita = Couple::factory()->create([
            'wedding_date' => '2026-11-24',
            'wedding_time' => '09:15',
            'timezone' => 'Asia/Makassar',
        ]);
        $this->assertSame('2026-11-24T09:15:00+08:00', $coupleWita->countdown_target_iso);

        $coupleWit = Couple::factory()->create([
            'wedding_date' => '2026-11-24',
            'wedding_time' => '10:00',
            'timezone' => 'Asia/Jayapura',
        ]);
        $this->assertSame('2026-11-24T10:00:00+09:00', $coupleWit->countdown_target_iso);
    }

    public function test_guest_invitation_renders_accurate_countdown_target_iso(): void
    {
        $template = Template::factory()->create(['slug' => 'serenity-blossom', 'name' => 'Serenity Blossom']);
        $couple = Couple::factory()->create([
            'template_id' => $template->id,
            'wedding_date' => '2026-11-24',
            'wedding_time' => '09:00',
            'timezone' => 'Asia/Jakarta',
            'sections_config' => [
                'countdown' => ['allowed' => true, 'enabled' => true, 'title' => 'Hari Bahagia'],
            ],
        ]);

        $response = $this->get(route('invite.show', ['couple' => $couple->slug]));

        $response->assertOk();
        $response->assertSee('2026-11-24T09:00:00+07:00');
    }

    public function test_visual_builder_can_save_wedding_time_and_timezone(): void
    {
        $template = Template::factory()->create(['slug' => 'serenity-blossom', 'name' => 'Serenity Blossom']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
        ]);

        $response = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'field' => 'wedding_time',
            'value' => '10:15',
        ]);
        $response->assertOk();
        $response->assertJson(['success' => true]);

        $response = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'field' => 'timezone',
            'value' => 'Asia/Jayapura',
        ]);
        $response->assertOk();
        $response->assertJson(['success' => true]);

        $couple->refresh();
        $this->assertSame('10:15', $couple->wedding_time);
        $this->assertSame('Asia/Jayapura', $couple->timezone);
    }
}
