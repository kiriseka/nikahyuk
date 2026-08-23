<?php

namespace Tests\Feature;

use App\Models\Couple;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_whatsapp_template_editor(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('couple.whatsapp.edit', $couple));

        $response->assertOk();
        $response->assertSee('Template Pesan WhatsApp');
        $response->assertSee('{guest-name}');
    }

    public function test_couple_can_update_whatsapp_template(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'bride_name' => 'Fatimah',
            'groom_name' => 'Ali',
        ]);

        $customTemplate = 'Assalamualaikum wr wb {guest-name}, kami {bride-name} & {groom-name} mengundang Anda pada {date} di {venue}. Link: {link}';

        $response = $this->actingAs($user)->put(route('couple.whatsapp.update', $couple), [
            'whatsapp_template' => $customTemplate,
        ]);

        $response->assertRedirect(route('couple.whatsapp.edit', $couple));
        $this->assertDatabaseHas('couples', [
            'id' => $couple->id,
            'whatsapp_template' => $customTemplate,
        ]);

        // Verify dynamic rendering on guest
        $couple->refresh();
        $guest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Ustaz Ahmad',
            'phone' => '081234567890',
        ]);

        $message = $guest->whatsapp_message;
        $this->assertStringContainsString('Assalamualaikum wr wb Ustaz Ahmad', $message);
        $this->assertStringContainsString('Fatimah & Ali', $message);
        $this->assertStringContainsString('to=Ustaz%20Ahmad', $message);
        $this->assertStringContainsString('t='.$guest->unique_token, $message);

        // Verify whatsapp link includes 62 format
        $this->assertStringContainsString('wa.me/6281234567890', $guest->whatsapp_link);
    }

    public function test_couple_can_reset_whatsapp_template_to_default(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'whatsapp_template' => 'Custom text',
        ]);

        $response = $this->actingAs($user)->post(route('couple.whatsapp.reset', $couple));

        $response->assertRedirect(route('couple.whatsapp.edit', $couple));
        $this->assertDatabaseHas('couples', [
            'id' => $couple->id,
            'whatsapp_template' => null,
        ]);
    }
}
