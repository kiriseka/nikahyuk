<?php

namespace Tests\Feature\Admin;

use App\Models\Couple;
use App\Models\MusicTrack;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoupleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_couples_list_with_search_and_filters(): void
    {
        $admin = User::factory()->admin()->create();
        $couple1 = Couple::factory()->create(['bride_name' => 'Siti Khadijah', 'groom_name' => 'Rahmat Hidayat']);
        $couple2 = Couple::factory()->create(['bride_name' => 'Jessica Mila', 'groom_name' => 'Yakup Hasibuan']);

        $response = $this->actingAs($admin)->get(route('admin.couples.index', ['search' => 'Khadijah']));

        $response->assertOk();
        $response->assertSee('Siti Khadijah');
        $response->assertDontSee('Jessica Mila');
    }

    public function test_admin_can_create_a_new_couple_account(): void
    {
        $admin = User::factory()->admin()->create();
        $template = Template::factory()->create(['slug' => 'elegant']);

        $response = $this->actingAs($admin)->post(route('admin.couples.store'), [
            'name' => 'Akun Pengantin Baru',
            'email' => 'pengantinbaru@example.com',
            'password' => 'secret123',
            'bride_name' => 'Zahra Amelia',
            'bride_nickname' => 'Zahra',
            'bride_parents' => 'Putri Bpk. Hasan & Ibu Aminah',
            'bride_instagram' => '@zahraamelia',
            'groom_name' => 'Fahri Pratama',
            'groom_nickname' => 'Fahri',
            'groom_parents' => 'Putra Bpk. Ridwan & Ibu Nur',
            'groom_instagram' => '@fahripratama',
            'slug' => 'zahra-dan-fahri',
            'wedding_date' => '2026-12-25',
            'plan' => 'premium',
            'template_id' => $template->id,
            'subscription_duration' => '1_year',
        ]);

        $response->assertRedirect(route('admin.couples.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'pengantinbaru@example.com',
            'role' => 'couple',
        ]);

        $this->assertDatabaseHas('couples', [
            'slug' => 'zahra-dan-fahri',
            'bride_name' => 'Zahra Amelia',
            'bride_parents' => 'Putri Bpk. Hasan & Ibu Aminah',
            'bride_instagram' => '@zahraamelia',
            'groom_name' => 'Fahri Pratama',
            'groom_parents' => 'Putra Bpk. Ridwan & Ibu Nur',
            'groom_instagram' => '@fahripratama',
            'plan' => 'premium',
            'is_active' => 1,
        ]);
    }

    public function test_admin_can_create_couple_with_music_track_from_library(): void
    {
        $admin = User::factory()->admin()->create();
        $template = Template::factory()->create(['slug' => 'elegant']);
        $track = MusicTrack::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.couples.store'), [
            'name' => 'Pengantin Musik Track',
            'email' => 'pengantinmusik@example.com',
            'password' => 'secret123',
            'bride_name' => 'Laila',
            'groom_name' => 'Majnun',
            'slug' => 'laila-majnun',
            'wedding_date' => '2026-12-25',
            'plan' => 'premium',
            'template_id' => $template->id,
            'music_track_id' => $track->id,
            'subscription_duration' => '1_year',
        ]);

        $response->assertRedirect(route('admin.couples.index'));

        $this->assertDatabaseHas('couples', [
            'slug' => 'laila-majnun',
            'music_track_id' => $track->id,
        ]);
    }

    public function test_admin_can_update_couple_details_and_subscription(): void
    {
        $admin = User::factory()->admin()->create();
        $couple = Couple::factory()->create(['bride_name' => 'Nama Lama', 'slug' => 'slug-lama']);

        $response = $this->actingAs($admin)->put(route('admin.couples.update', $couple), [
            'name' => 'Updated Account Name',
            'email' => $couple->user->email,
            'bride_name' => 'Nama Baru',
            'bride_parents' => 'Putri Bpk. Sukiman',
            'bride_instagram' => '@namabaru',
            'groom_name' => $couple->groom_name,
            'groom_parents' => 'Putra Bpk. Joko',
            'groom_instagram' => '@groombaru',
            'slug' => 'slug-baru',
            'wedding_date' => '2026-11-10',
            'plan' => 'premium',
            'template_id' => $couple->template_id,
            'subscription_expires_at' => '2027-01-01',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.couples.index'));
        $this->assertDatabaseHas('couples', [
            'id' => $couple->id,
            'bride_name' => 'Nama Baru',
            'bride_parents' => 'Putri Bpk. Sukiman',
            'bride_instagram' => '@namabaru',
            'groom_parents' => 'Putra Bpk. Joko',
            'groom_instagram' => '@groombaru',
            'slug' => 'slug-baru',
            'plan' => 'premium',
        ]);
    }

    public function test_admin_can_toggle_couple_active_status(): void
    {
        $admin = User::factory()->admin()->create();
        $couple = Couple::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.couples.toggle-active', $couple));

        $response->assertRedirect();
        $this->assertDatabaseHas('couples', [
            'id' => $couple->id,
            'is_active' => 0,
        ]);
    }

    public function test_admin_can_extend_subscription(): void
    {
        $admin = User::factory()->admin()->create();
        $couple = Couple::factory()->create(['subscription_expires_at' => now()->subDay()]);

        $response = $this->actingAs($admin)->post(route('admin.couples.extend-subscription', $couple), [
            'duration' => '30_days',
        ]);

        $response->assertRedirect();
        $couple->refresh();
        $this->assertTrue($couple->subscription_expires_at->isFuture());
    }

    public function test_admin_can_delete_couple_account(): void
    {
        $admin = User::factory()->admin()->create();
        $couple = Couple::factory()->create();
        $userId = $couple->user_id;

        $response = $this->actingAs($admin)->delete(route('admin.couples.destroy', $couple));

        $response->assertRedirect(route('admin.couples.index'));
        $this->assertDatabaseMissing('couples', ['id' => $couple->id]);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }
}
