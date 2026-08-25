<?php

namespace Tests\Feature\Admin;

use App\Models\PlanTier;
use App\Models\User;
use Database\Seeders\PlanTierSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanTierManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PlanTierSeeder::class);
    }

    public function test_guest_cannot_access_plan_tiers_management(): void
    {
        $response = $this->get(route('admin.plan-tiers.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_couple_user_cannot_access_plan_tiers_management(): void
    {
        $user = User::factory()->create(['role' => 'couple']);

        $response = $this->actingAs($user)
            ->get(route('admin.plan-tiers.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_view_plan_tiers_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->get(route('admin.plan-tiers.index'));

        $response->assertOk();
        $response->assertSee('Konfigurasi Paket Akun');
        $response->assertSee('Free / Trial');
        $response->assertSee('Bronze / Hemat');
        $response->assertSee('Silver / Pro');
        $response->assertSee('Gold / VIP');
    }

    public function test_admin_can_update_plan_tier_limits_pricing_and_permissions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tier = PlanTier::where('code', 'free')->firstOrFail();

        $response = $this->actingAs($admin)
            ->put(route('admin.plan-tiers.update', $tier), [
                'name' => 'Free Starter',
                'price' => 0,
                'max_guests' => 30, // Changed from 20 to 30
                'max_gallery_photos' => 6,
                'max_events' => 3,
                'max_gift_accounts' => 1,
                'allowed_template_tiers' => ['free', 'bronze'],
                'can_calendar_sync' => '1',
                'can_visual_builder' => '1',
                'description' => 'Paket pemula dengan 30 tamu.',
            ]);

        $response->assertRedirect(route('admin.plan-tiers.index'));
        $response->assertSessionHas('success');

        $tier->refresh();
        $this->assertEquals('Free Starter', $tier->name);
        $this->assertEquals(30, $tier->max_guests);
        $this->assertEquals(6, $tier->max_gallery_photos);
        $this->assertEquals(['free', 'bronze'], $tier->allowed_template_tiers);
        $this->assertTrue($tier->can_calendar_sync);
        $this->assertTrue($tier->can_visual_builder);
    }
}
