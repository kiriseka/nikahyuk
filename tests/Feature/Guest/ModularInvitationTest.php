<?php

namespace Tests\Feature\Guest;

use App\Models\Couple;
use App\Models\GalleryPhoto;
use App\Models\GiftAccount;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModularInvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_story_section_is_rendered_when_enabled(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'story' => 'Kisah cinta kami yang berawal di Bandung.',
            'sections_config' => [
                'story' => ['allowed' => true, 'enabled' => true, 'title' => 'Cerita Cinta'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee('Kisah cinta kami yang berawal di Bandung.');
    }

    public function test_story_section_is_hidden_when_disabled_even_if_story_text_exists(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'story' => 'Rahasia kisah cinta yang tidak ingin ditampilkan.',
            'sections_config' => [
                'story' => ['allowed' => true, 'enabled' => false, 'title' => 'Cerita Cinta'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertDontSee('Rahasia kisah cinta yang tidak ingin ditampilkan.');
    }

    public function test_story_section_is_hidden_when_disallowed_by_admin(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'story' => 'Kisah tersembunyi yang dilarang admin.',
            'sections_config' => [
                'story' => ['allowed' => false, 'enabled' => true, 'title' => 'Cerita Cinta'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertDontSee('Kisah tersembunyi yang dilarang admin.');
    }

    public function test_gift_section_is_hidden_when_disabled_even_with_gift_accounts(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'sections_config' => [
                'gift' => ['allowed' => true, 'enabled' => false, 'title' => 'Tanda Kasih'],
            ],
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'bank_name' => 'BCA',
            'account_number' => '9988776655',
            'account_name' => 'John Doe',
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertDontSee('9988776655');
    }

    public function test_audio_player_is_rendered_when_music_is_enabled(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'music_url' => 'https://example.com/wedding-audio.mp3',
            'sections_config' => [
                'music' => ['allowed' => true, 'enabled' => true, 'title' => 'Musik Latar'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee('https://example.com/wedding-audio.mp3');
        $response->assertSee('ambient-audio');
    }

    public function test_countdown_is_rendered_when_enabled(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'wedding_date' => now()->addMonths(1),
            'sections_config' => [
                'countdown' => ['allowed' => true, 'enabled' => true, 'title' => 'Hitung Mundur'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee('countdownTimer');
        $response->assertSee('id="countdown"', false);
    }

    public function test_quote_section_is_rendered_when_enabled(): void
    {
        $template = Template::factory()->create(['slug' => 'serenity-blossom']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'cover_title' => 'The Engagement Ceremony',
            'greeting_badge' => 'Pemberkatan Pernikahan',
            'quote_content' => 'Kasih itu tidak berkesudahan.',
            'quote_source' => '1 Korintus 13:8',
            'sections_config' => [
                'quote' => ['allowed' => true, 'enabled' => true, 'title' => 'Ayat Suci Pernikahan'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee('The Engagement Ceremony');
        $response->assertSee('Pemberkatan Pernikahan');
        $response->assertSee('Kasih itu tidak berkesudahan.');
        $response->assertSee('1 Korintus 13:8');
    }

    public function test_quote_section_is_hidden_when_disabled(): void
    {
        $template = Template::factory()->create(['slug' => 'serenity-blossom']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'quote_content' => 'Kutipan rahasia yang dinonaktifkan.',
            'sections_config' => [
                'quote' => ['allowed' => true, 'enabled' => false, 'title' => 'Ayat Suci'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertDontSee('Kutipan rahasia yang dinonaktifkan.');
    }

    public function test_gallery_photos_are_rendered_with_valid_urls_on_guest_page(): void
    {
        $template = Template::factory()->create(['slug' => 'serenity-blossom']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'sections_config' => [
                'gallery' => ['allowed' => true, 'enabled' => true, 'title' => 'Galeri Foto Prewedding'],
            ],
        ]);

        $photo = GalleryPhoto::factory()->create([
            'couple_id' => $couple->id,
            'disk' => 'public',
            'path' => "gallery/{$couple->id}/beautiful_photo.webp",
            'caption' => 'Momen Indah Berdua',
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee($photo->url);
        $response->assertSee('Momen Indah Berdua');
    }
}
