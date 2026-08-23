<?php

namespace Tests\Feature\Guest;

use App\Livewire\GuestbookWall;
use App\Models\Couple;
use App\Models\GuestbookMessage;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class GuestbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_message_via_livewire(): void
    {
        $template = Template::factory()->create(['slug' => 'sunda-blue', 'name' => 'Sunda Blue']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
        ]);

        Livewire::test(GuestbookWall::class, ['couple' => $couple, 'prefillName' => 'Sahabat Pengantin'])
            ->set('guestName', 'Sahabat Pengantin')
            ->set('message', 'Semoga samawa dan berkah pernikahannya!')
            ->call('postMessage')
            ->assertSet('submitted', true)
            ->assertSee('Semoga samawa dan berkah pernikahannya!');

        $this->assertDatabaseHas('guestbook_messages', [
            'couple_id' => $couple->id,
            'guest_name' => 'Sahabat Pengantin',
            'message' => 'Semoga samawa dan berkah pernikahannya!',
            'is_approved' => 1,
        ]);
    }

    public function test_guestbook_renders_scrollable_container_with_multiple_messages(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
        ]);

        GuestbookMessage::factory()->count(10)->create([
            'couple_id' => $couple->id,
            'is_approved' => true,
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee('10 Ucapan &amp; Doa Restu', false);
        $response->assertSee('max-height: 380px', false);
    }
}
