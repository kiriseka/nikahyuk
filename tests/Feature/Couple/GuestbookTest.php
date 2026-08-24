<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\GuestbookMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_guestbook_management_page(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'is_active' => true,
        ]);

        $message = GuestbookMessage::factory()->create([
            'couple_id' => $couple->id,
            'guest_name' => 'Budi Santoso',
            'message' => 'Selamat menempuh hidup baru!',
            'is_approved' => true,
        ]);

        $response = $this->actingAs($user)->get(route('couple.guestbook.index', $couple));

        $response->assertOk();
        $response->assertSee('Doa &amp; Ucapan Restu Tamu', false);
        $response->assertSee('Budi Santoso');
        $response->assertSee('Selamat menempuh hidup baru!');
    }

    public function test_couple_cannot_see_messages_belonging_to_another_couple(): void
    {
        $user1 = User::factory()->create(['role' => 'couple']);
        $couple1 = Couple::factory()->create(['user_id' => $user1->id, 'is_active' => true]);

        $user2 = User::factory()->create(['role' => 'couple']);
        $couple2 = Couple::factory()->create(['user_id' => $user2->id, 'is_active' => true]);

        $msg1 = GuestbookMessage::factory()->create([
            'couple_id' => $couple1->id,
            'guest_name' => 'Pesan Milik Pasangan 1',
        ]);

        $msg2 = GuestbookMessage::factory()->create([
            'couple_id' => $couple2->id,
            'guest_name' => 'Pesan Milik Pasangan 2',
        ]);

        $response = $this->actingAs($user1)->get(route('couple.guestbook.index', $couple1));

        $response->assertOk();
        $response->assertSee('Pesan Milik Pasangan 1');
        $response->assertDontSee('Pesan Milik Pasangan 2');
    }

    public function test_couple_can_search_and_filter_guestbook_messages(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'is_active' => true]);

        GuestbookMessage::factory()->create([
            'couple_id' => $couple->id,
            'guest_name' => 'Andi Wijaya',
            'message' => 'Semoga sakinah mawaddah warahmah',
            'is_approved' => true,
        ]);

        GuestbookMessage::factory()->create([
            'couple_id' => $couple->id,
            'guest_name' => 'Spammer Jahil',
            'message' => 'Klik link ini dapat uang gratis',
            'is_approved' => false,
        ]);

        // Search by keyword
        $searchResponse = $this->actingAs($user)->get(route('couple.guestbook.index', [
            'couple' => $couple,
            'search' => 'Andi',
        ]));
        $searchResponse->assertOk();
        $searchResponse->assertSee('Andi Wijaya');
        $searchResponse->assertDontSee('Spammer Jahil');

        // Filter by approved status
        $approvedResponse = $this->actingAs($user)->get(route('couple.guestbook.index', [
            'couple' => $couple,
            'status' => 'approved',
        ]));
        $approvedResponse->assertOk();
        $approvedResponse->assertSee('Andi Wijaya');
        $approvedResponse->assertDontSee('Spammer Jahil');

        // Filter by pending/hidden status
        $pendingResponse = $this->actingAs($user)->get(route('couple.guestbook.index', [
            'couple' => $couple,
            'status' => 'pending',
        ]));
        $pendingResponse->assertOk();
        $pendingResponse->assertSee('Spammer Jahil');
        $pendingResponse->assertDontSee('Andi Wijaya');
    }

    public function test_couple_can_toggle_approval_visibility_of_their_message(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'is_active' => true]);

        $message = GuestbookMessage::factory()->create([
            'couple_id' => $couple->id,
            'guest_name' => 'Tamu Usil',
            'message' => 'Pesan mengganggu',
            'is_approved' => true,
        ]);

        $response = $this->actingAs($user)->post(route('couple.guestbook.toggle-approval', [$couple, $message]));

        $response->assertRedirect();
        $this->assertFalse($message->fresh()->is_approved);

        // Toggle back
        $response2 = $this->actingAs($user)->post(route('couple.guestbook.toggle-approval', [$couple, $message]));
        $response2->assertRedirect();
        $this->assertTrue($message->fresh()->is_approved);
    }

    public function test_couple_cannot_toggle_approval_of_another_couples_message(): void
    {
        $user1 = User::factory()->create(['role' => 'couple']);
        $couple1 = Couple::factory()->create(['user_id' => $user1->id, 'is_active' => true]);

        $user2 = User::factory()->create(['role' => 'couple']);
        $couple2 = Couple::factory()->create(['user_id' => $user2->id, 'is_active' => true]);

        $messageOfCouple2 = GuestbookMessage::factory()->create([
            'couple_id' => $couple2->id,
            'is_approved' => true,
        ]);

        $response = $this->actingAs($user1)->post(route('couple.guestbook.toggle-approval', [$couple1, $messageOfCouple2]));

        $response->assertNotFound();
        $this->assertTrue($messageOfCouple2->fresh()->is_approved);
    }

    public function test_couple_can_delete_unwanted_guestbook_message(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'is_active' => true]);

        $message = GuestbookMessage::factory()->create([
            'couple_id' => $couple->id,
            'guest_name' => 'Spammer Jahil',
            'message' => 'Spam link berbahaya',
        ]);

        $response = $this->actingAs($user)->delete(route('couple.guestbook.destroy', [$couple, $message]));

        $response->assertRedirect(route('couple.guestbook.index', $couple));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('guestbook_messages', [
            'id' => $message->id,
        ]);
    }

    public function test_couple_cannot_delete_another_couples_guestbook_message(): void
    {
        $user1 = User::factory()->create(['role' => 'couple']);
        $couple1 = Couple::factory()->create(['user_id' => $user1->id, 'is_active' => true]);

        $user2 = User::factory()->create(['role' => 'couple']);
        $couple2 = Couple::factory()->create(['user_id' => $user2->id, 'is_active' => true]);

        $messageOfCouple2 = GuestbookMessage::factory()->create([
            'couple_id' => $couple2->id,
            'guest_name' => 'Pesan Couple 2',
        ]);

        $response = $this->actingAs($user1)->delete(route('couple.guestbook.destroy', [$couple1, $messageOfCouple2]));

        $response->assertNotFound();
        $this->assertDatabaseHas('guestbook_messages', [
            'id' => $messageOfCouple2->id,
        ]);
    }
}
