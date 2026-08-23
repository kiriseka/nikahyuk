<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\Guest;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_custom_link_generator_on_guests_page(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'budi-dan-ani',
            'bride_name' => 'Ani Rahayu',
            'groom_name' => 'Budi Santoso',
        ]);

        $response = $this->actingAs($user)->get(route('couple.guests.index', $couple));

        $response->assertOk();
        $response->assertSee('+ Buat Link Custom');
        $response->assertSee('Buat Link Undangan Khusus');
        $response->assertSee('budi-dan-ani/invite');
    }

    public function test_couple_can_view_custom_link_generator_on_dashboard_overview(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'budi-dan-ani',
        ]);

        $response = $this->actingAs($user)->get(route('couple.dashboard', $couple));

        $response->assertOk();
        $response->assertSee('Buat Link Khusus Nama Tamu');
        $response->assertSee('Buat Link Undangan Khusus');
    }

    public function test_couple_render_whatsapp_message_supports_custom_guest_name(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $couple = Couple::factory()->create([
            'template_id' => $template->id,
            'slug' => 'budi-dan-ani',
            'bride_name' => 'Ani',
            'groom_name' => 'Budi',
        ]);

        $customName = 'Bpk. Bambang & Rekan Kantor';
        $message = $couple->renderWhatsappMessage(guest: null, template: null, customGuestName: $customName);

        $this->assertStringContainsString('Kepada Yth. Bpk. Bambang & Rekan Kantor', $message);
        $this->assertStringContainsString('budi-dan-ani/invite?to=', $message);
        $this->assertStringContainsString('Bambang', $message);
    }

    public function test_custom_guest_link_displays_name_on_public_invitation_without_adding_to_database(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
        $couple = Couple::factory()->create([
            'template_id' => $template->id,
            'slug' => 'budi-dan-ani',
            'bride_name' => 'Ani',
            'groom_name' => 'Budi',
        ]);

        $customGuestName = 'Sahabat SMA 3 Bandung';

        $response = $this->get(route('invite.show', [
            'couple' => $couple,
            'to' => $customGuestName,
        ]));

        $response->assertOk();
        $response->assertSee('Sahabat SMA 3 Bandung');

        // Confirm that no record was added to guests database table
        $this->assertSame(0, Guest::where('couple_id', $couple->id)->count());
    }
}
