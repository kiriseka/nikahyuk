<?php

namespace Tests\Feature\Admin;

use App\Models\Couple;
use App\Models\GuestbookMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestbookModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_filter_guestbook_messages(): void
    {
        $admin = User::factory()->admin()->create();
        $couple = Couple::factory()->create();
        $msg = GuestbookMessage::factory()->create([
            'couple_id' => $couple->id,
            'guest_name' => 'Bambang Pamungkas',
            'message' => 'Selamat menempuh hidup baru!',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.guestbook.index', ['search' => 'Bambang']));

        $response->assertOk();
        $response->assertSee('Bambang Pamungkas');
        $response->assertSee('Selamat menempuh hidup baru!');
    }

    public function test_admin_can_toggle_approval_status(): void
    {
        $admin = User::factory()->admin()->create();
        $msg = GuestbookMessage::factory()->create(['is_approved' => true]);

        $response = $this->actingAs($admin)->post(route('admin.guestbook.toggle-approval', $msg));

        $response->assertRedirect();
        $this->assertDatabaseHas('guestbook_messages', [
            'id' => $msg->id,
            'is_approved' => 0,
        ]);
    }

    public function test_admin_can_delete_inappropriate_message(): void
    {
        $admin = User::factory()->admin()->create();
        $msg = GuestbookMessage::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.guestbook.destroy', $msg));

        $response->assertRedirect();
        $this->assertDatabaseMissing('guestbook_messages', ['id' => $msg->id]);
    }
}
