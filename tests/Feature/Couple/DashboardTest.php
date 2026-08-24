<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_dashboard_with_setup_checklist_and_grouped_hubs(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('couple.dashboard', $couple));

        $response->assertOk();
        $response->assertSee('Panduan Langkah Awal Menyiapkan Undangan');
        $response->assertSee('Pusat Pengaturan &amp; Fitur Pernikahan', false);
        $response->assertSee('Desain &amp; Konten Undangan', false);
        $response->assertSee('Tamu &amp; Sebar Undangan', false);
        $response->assertSee('Hari-H &amp; Resepsi', false);
    }
}
