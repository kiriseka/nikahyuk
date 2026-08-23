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

class SundaBlueTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_sunda_blue_template_renders_successfully(): void
    {
        $template = Template::factory()->create([
            'name' => 'Sunda Blue',
            'slug' => 'sunda-blue',
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'bride_name' => 'Siti Nurbaya',
            'bride_parents' => 'Putri dari Bpk. Bagindo Sulaiman',
            'bride_instagram' => '@sitinurbaya',
            'groom_name' => 'Ahmad Dahlan',
            'groom_parents' => 'Putra dari Bpk. KH Abu Bakar',
            'groom_instagram' => '@ahmaddahlan',
            'story' => 'Pertemuan manis di Bandung Jawa Barat.',
            'music_url' => 'https://example.com/sunda-music.mp3',
            'venue_name' => 'Gedung Sate Bandung',
            'venue_address' => 'Jl. Diponegoro No. 22, Citarum, Bandung',
            'venue_lat' => -6.902484,
            'venue_lng' => 107.618816,
            'wedding_date' => now()->addDays(20),
            'sections_config' => [
                'story' => ['allowed' => true, 'enabled' => true, 'title' => 'Cerita Cinta'],
                'countdown' => ['allowed' => true, 'enabled' => true, 'title' => 'Hitung Mundur'],
                'events' => ['allowed' => true, 'enabled' => true, 'title' => 'Rangkaian Acara'],
                'location' => ['allowed' => true, 'enabled' => true, 'title' => 'Lokasi Acara'],
                'gallery' => ['allowed' => true, 'enabled' => true, 'title' => 'Galeri Foto'],
                'gift' => ['allowed' => true, 'enabled' => true, 'title' => 'Tanda Kasih'],
                'rsvp' => ['allowed' => true, 'enabled' => true, 'title' => 'RSVP Online'],
                'guestbook' => ['allowed' => true, 'enabled' => true, 'title' => 'Ucapan & Doa'],
                'music' => ['allowed' => true, 'enabled' => true, 'title' => 'Musik Latar'],
            ],
        ]);

        Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Akad Nikah Tradisional Sunda',
            'start_time' => now()->addDays(20)->setHour(8)->setMinute(0),
        ]);

        GalleryPhoto::factory()->create([
            'couple_id' => $couple->id,
            'caption' => 'Prewedding Sunda',
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'Ahmad Dahlan',
        ]);

        $response = $this->get(route('invite.show', [
            'couple' => $couple,
            'to' => 'Raden Mas Danang',
        ]));

        $response->assertOk();
        $response->assertSee('Siti Nurbaya');
        $response->assertSee('Putri dari Bpk. Bagindo Sulaiman');
        $response->assertSee('@sitinurbaya');
        $response->assertSee('Ahmad Dahlan');
        $response->assertSee('Putra dari Bpk. KH Abu Bakar');
        $response->assertSee('@ahmaddahlan');
        $response->assertSee('Raden Mas Danang');
        $response->assertSee('Buka Undangan');
        $response->assertSee('The Wedding Of');
        $response->assertSee('Akad Nikah Tradisional Sunda');
        $response->assertSee('Gedung Sate Bandung');
        $response->assertSee('Pertemuan manis di Bandung Jawa Barat.');
        $response->assertSee('1234567890');
        $response->assertSee('https://example.com/sunda-music.mp3');
        $response->assertSee('bg-music-sunda');
        $response->assertSee('aos.css');
        $response->assertSee('aos.js');
        $response->assertSee('sunda-particles-container');
        $response->assertSee('sundaBlueController');
        $response->assertSee('data-parallax-3d');
    }

    public function test_sunda_blue_respects_modular_toggles(): void
    {
        $template = Template::factory()->create([
            'name' => 'Sunda Blue',
            'slug' => 'sunda-blue',
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'story' => 'Rahasia cinta yang disembunyikan.',
            'music_url' => 'https://example.com/hidden-song.mp3',
            'sections_config' => [
                'story' => ['allowed' => true, 'enabled' => false, 'title' => 'Cerita Cinta'],
                'music' => ['allowed' => true, 'enabled' => false, 'title' => 'Musik Latar'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertDontSee('Rahasia cinta yang disembunyikan.');
        $response->assertDontSee('https://example.com/hidden-song.mp3');
    }
}
