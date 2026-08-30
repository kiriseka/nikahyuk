<?php

namespace Tests\Feature\Guest;

use App\Models\Couple;
use App\Models\Event;
use App\Models\GalleryPhoto;
use App\Models\GiftAccount;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoyalEmeraldTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_royal_emerald_template_renders_successfully(): void
    {
        $template = Template::factory()->create([
            'name' => 'Royal Emerald',
            'slug' => 'royal-emerald',
            'tier' => 'gold',
            'is_active' => true,
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'groom_name' => 'Raden Arya',
            'bride_name' => 'Dewi Arum',
            'cover_title' => 'The Royal Matrimony',
            'greeting_badge' => 'Walimatul Ursy',
            'quote_arabic' => 'وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا',
            'quote_content' => 'Dan di antara tanda-tanda kebesaran-Nya...',
            'quote_source' => 'QS. Ar-Rum: 21',
            'venue_name' => 'Grand Emerald Ballroom',
            'venue_address' => 'Jl. Sudirman No. 1, Jakarta',
            'wedding_date' => now()->addMonths(2),
        ]);

        Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Akad Nikah',
            'location' => 'Grand Emerald Ballroom',
            'address' => 'Jl. Sudirman No. 1, Jakarta',
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee('Raden Arya');
        $response->assertSee('Dewi Arum');
        $response->assertSee('The Royal Matrimony');
        $response->assertSee('Walimatul Ursy');
        $response->assertSee('Grand Emerald Ballroom');
        $response->assertSee('re-manga-page');
        $response->assertSee('data-builder-section="hero"', false);
        $response->assertSee('data-builder-section="profile"', false);
        $response->assertSee('data-builder-section="events"', false);
    }

    public function test_royal_emerald_displays_bottom_navbar_and_audio_player(): void
    {
        $template = Template::factory()->create([
            'name' => 'Royal Emerald',
            'slug' => 'royal-emerald',
            'tier' => 'gold',
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'music_url' => 'https://example.com/emerald-audio.mp3',
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee('https://example.com/emerald-audio.mp3');
        $response->assertSee("scrollToSection('hero')", false);
        $response->assertSee("scrollToSection('profile')", false);
        $response->assertSee('Utama');
        $response->assertSee('Mempelai');
    }

    public function test_royal_emerald_renders_gallery_and_gift_sections(): void
    {
        $template = Template::factory()->create([
            'name' => 'Royal Emerald',
            'slug' => 'royal-emerald',
            'tier' => 'gold',
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
        ]);

        GalleryPhoto::factory()->create([
            'couple_id' => $couple->id,
            'path' => 'photos/test1.jpg',
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'Raden Arya',
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertSee('Galeri Foto');
        $response->assertSee('1234567890');
        $response->assertSee('Raden Arya');
        $response->assertSee('BCA');
    }

    public function test_royal_emerald_builder_mode_hides_cover(): void
    {
        $template = Template::factory()->create([
            'name' => 'Royal Emerald',
            'slug' => 'royal-emerald',
            'tier' => 'gold',
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'plan' => 'gold',
        ]);

        $response = $this->actingAs($user)->get(route('couple.builder.index', $couple));

        $response->assertOk();
        $response->assertSee('display: none !important', false);
    }
}
