<?php

namespace Tests\Feature\Admin;

use App\Models\Couple;
use App\Models\Guest;
use App\Models\GuestbookMessage;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_regular_couple_user_cannot_access_admin_dashboard(): void
    {
        $coupleUser = User::factory()->couple()->create();

        $response = $this->actingAs($coupleUser)->get(route('admin.dashboard'));
        $response->assertForbidden();
    }

    public function test_admin_can_view_dashboard_and_stats(): void
    {
        $admin = User::factory()->admin()->create();
        $template = Template::factory()->create(['name' => 'Elegant Gold', 'slug' => 'elegant-gold']);
        $couple = Couple::factory()->create([
            'template_id' => $template->id,
            'plan' => 'premium',
            'is_active' => true,
        ]);
        Guest::factory()->create(['couple_id' => $couple->id, 'rsvp_status' => 'attending']);
        GuestbookMessage::factory()->create(['couple_id' => $couple->id, 'is_approved' => true]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Selamat Datang di Admin TemanHidup');
        $response->assertSee($couple->bride_name);
        $response->assertSee('Elegant Gold');
    }
}
