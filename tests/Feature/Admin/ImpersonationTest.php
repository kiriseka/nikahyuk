<?php

namespace Tests\Feature\Admin;

use App\Models\Couple;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImpersonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_impersonate_couple_and_access_their_portal(): void
    {
        $admin = User::factory()->admin()->create();
        $coupleUser = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $coupleUser->id]);

        $response = $this->actingAs($admin)->post(route('admin.couples.impersonate', $couple));

        $response->assertRedirect(route('couple.dashboard', $couple));
        $this->assertAuthenticatedAs($coupleUser);
        $this->assertEquals($admin->id, session('impersonator_id'));
    }

    public function test_admin_can_leave_impersonation_and_restore_admin_session(): void
    {
        $admin = User::factory()->admin()->create();
        $coupleUser = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $coupleUser->id]);

        // Start impersonation session
        $this->actingAs($coupleUser);
        session(['impersonator_id' => $admin->id]);

        $response = $this->post(route('admin.impersonate.leave'));

        $response->assertRedirect(route('admin.couples.index'));
        $this->assertAuthenticatedAs($admin);
        $this->assertFalse(session()->has('impersonator_id'));
    }
}
