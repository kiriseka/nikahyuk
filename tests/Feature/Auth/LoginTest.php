<?php

namespace Tests\Feature\Auth;

use App\Models\Couple;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('login'));
        $response->assertOk();
    }

    public function test_couple_user_can_login_and_is_redirected_to_their_dashboard(): void
    {
        $user = User::factory()->couple()->create([
            'email' => 'pengantin@example.com',
            'password' => bcrypt('password123'),
        ]);

        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'slug' => 'budi-dan-ani',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'pengantin@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('couple.dashboard', ['couple' => 'budi-dan-ani']));
        $this->assertAuthenticatedAs($user);

        // Access couple dashboard
        $dashboardResponse = $this->actingAs($user)->get(route('couple.dashboard', ['couple' => 'budi-dan-ani']));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee($couple->bride_name);
    }

    public function test_admin_user_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@temanhidup.my.id',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'admin@temanhidup.my.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        // Access admin dashboard & templates create
        $dashboardResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboardResponse->assertOk();

        $createTemplateResponse = $this->actingAs($admin)->get(route('admin.templates.create'));
        $createTemplateResponse->assertOk();
    }
}
