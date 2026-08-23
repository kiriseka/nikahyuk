<?php

namespace Tests\Feature;

use App\Models\Couple;
use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestSegmentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_create_guest_with_category_and_table_number(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'silver']);

        $response = $this->actingAs($user)->post(route('couple.guests.store', $couple), [
            'name' => 'Bpk. Prof. Bambang (VIP)',
            'phone' => '6281234567890',
            'party_size' => 2,
            'rsvp_status' => 'pending',
            'category' => 'vip',
            'table_number' => 'VIP-01',
            'dietary_notes' => 'Vegetarian',
            'custom_greeting' => 'Selamat datang Bapak Pembimbing!',
        ]);

        $response->assertRedirect(route('couple.guests.index', $couple));

        $this->assertDatabaseHas('guests', [
            'couple_id' => $couple->id,
            'name' => 'Bpk. Prof. Bambang (VIP)',
            'category' => 'vip',
            'table_number' => 'VIP-01',
            'custom_greeting' => 'Selamat datang Bapak Pembimbing!',
        ]);
    }

    public function test_couple_can_filter_guests_by_category(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'silver']);

        Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Tamu VIP Ahmad',
            'category' => 'vip',
        ]);
        Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Tamu Keluarga Budi',
            'category' => 'family',
        ]);

        $responseVip = $this->actingAs($user)->get(route('couple.guests.index', [
            'couple' => $couple,
            'category' => 'vip',
        ]));

        $responseVip->assertOk();
        $responseVip->assertSee('Tamu VIP Ahmad');
        $responseVip->assertDontSee('Tamu Keluarga Budi');

        $responseFamily = $this->actingAs($user)->get(route('couple.guests.index', [
            'couple' => $couple,
            'category' => 'family',
        ]));

        $responseFamily->assertOk();
        $responseFamily->assertSee('Tamu Keluarga Budi');
        $responseFamily->assertDontSee('Tamu VIP Ahmad');
    }

    public function test_couple_can_bulk_import_guests_with_category_and_table_number(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'silver']);

        $rawText = "Budi Santoso, 628111, 2, Halal, Keluarga, Meja A1\n"
                 ."Prof. Hendra, 628222, 1, , VIP, VIP 01\n"
                 ."Siti Sahabat, 628333, 2, , Sahabat, Meja B2\n"
                 .'Fulan Reguler';

        $response = $this->actingAs($user)->post(route('couple.guests.import.process', $couple), [
            'raw_text' => $rawText,
        ]);

        $response->assertRedirect(route('couple.guests.index', $couple));

        $this->assertDatabaseHas('guests', [
            'couple_id' => $couple->id,
            'name' => 'Budi Santoso',
            'category' => 'family',
            'table_number' => 'Meja A1',
        ]);
        $this->assertDatabaseHas('guests', [
            'couple_id' => $couple->id,
            'name' => 'Prof. Hendra',
            'category' => 'vip',
            'table_number' => 'VIP 01',
        ]);
        $this->assertDatabaseHas('guests', [
            'couple_id' => $couple->id,
            'name' => 'Siti Sahabat',
            'category' => 'close_friends',
            'table_number' => 'Meja B2',
        ]);
        $this->assertDatabaseHas('guests', [
            'couple_id' => $couple->id,
            'name' => 'Fulan Reguler',
            'category' => 'regular',
        ]);
    }

    public function test_invitation_filters_events_by_guest_category(): void
    {
        $couple = Couple::factory()->create(['is_active' => true]);

        // Event 1: Public (all)
        $publicEvent = Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Resepsi Akbar (Publik)',
            'allowed_categories' => ['all'],
        ]);

        // Event 2: VIP only
        $vipEvent = Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'VIP Gala Dinner',
            'allowed_categories' => ['vip'],
        ]);

        // Event 3: Family only
        $familyEvent = Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Akad Nikah Khidmat (Keluarga)',
            'allowed_categories' => ['family'],
        ]);

        $vipGuest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Tamu Kehormatan',
            'category' => 'vip',
            'table_number' => 'VIP 01',
        ]);

        $familyGuest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Paman Hasan',
            'category' => 'family',
        ]);

        $regularGuest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Teman Kantor',
            'category' => 'regular',
        ]);

        // 1. VIP guest view
        $responseVip = $this->get(route('invite.show', [
            'couple' => $couple->slug,
            't' => $vipGuest->unique_token,
        ]));
        $responseVip->assertOk();
        $responseVip->assertSee('Resepsi Akbar (Publik)');
        $responseVip->assertSee('VIP Gala Dinner');
        $responseVip->assertDontSee('Akad Nikah Khidmat (Keluarga)');

        // 2. Family guest view
        $responseFamily = $this->get(route('invite.show', [
            'couple' => $couple->slug,
            't' => $familyGuest->unique_token,
        ]));
        $responseFamily->assertOk();
        $responseFamily->assertSee('Resepsi Akbar (Publik)');
        $responseFamily->assertSee('Akad Nikah Khidmat (Keluarga)');
        $responseFamily->assertDontSee('VIP Gala Dinner');

        // 3. Regular guest view
        $responseRegular = $this->get(route('invite.show', [
            'couple' => $couple->slug,
            't' => $regularGuest->unique_token,
        ]));
        $responseRegular->assertOk();
        $responseRegular->assertSee('Resepsi Akbar (Publik)');
        $responseRegular->assertDontSee('VIP Gala Dinner');
        $responseRegular->assertDontSee('Akad Nikah Khidmat (Keluarga)');
    }

    public function test_invitation_displays_vip_and_table_greeting(): void
    {
        $couple = Couple::factory()->create(['is_active' => true]);

        $vipGuest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Bpk. Walikota',
            'category' => 'vip',
            'table_number' => 'VVIP-1',
            'custom_greeting' => 'Terima kasih atas bimbingan Bapak.',
        ]);

        $response = $this->get(route('invite.show', [
            'couple' => $couple->slug,
            't' => $vipGuest->unique_token,
        ]));

        $response->assertOk();
        $response->assertSee('Bpk. Walikota');
        $response->assertSee('Tamu Kehormatan (VIP)');
        $response->assertSee('Meja: VVIP-1');
        $response->assertSee('Terima kasih atas bimbingan Bapak.');
    }
}
