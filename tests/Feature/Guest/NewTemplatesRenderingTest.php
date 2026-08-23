<?php

namespace Tests\Feature\Guest;

use App\Models\Couple;
use App\Models\Event;
use App\Models\GalleryPhoto;
use App\Models\GiftAccount;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NewTemplatesRenderingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function templateSlugProvider(): array
    {
        return [
            'Javanese Keraton' => ['javanese-keraton'],
            'Minang Padang' => ['minang-padang'],
            'Japanese Zen' => ['japanese-zen'],
            'Celestial Starlight' => ['celestial-starlight'],
            'Emerald Botanical' => ['emerald-botanical'],
            'Boho Terracotta' => ['boho-terracotta'],
            'Cyber Neon' => ['cyber-neon'],
            'Cute Cartoon' => ['cute-cartoon'],
            'Editorial Vogue' => ['editorial-vogue'],
            'Oceanic Glamour' => ['oceanic-glamour'],
        ];
    }

    #[DataProvider('templateSlugProvider')]
    public function test_template_renders_successfully_with_complete_data(string $slug): void
    {
        $template = Template::factory()->create([
            'name' => ucwords(str_replace('-', ' ', $slug)),
            'slug' => $slug,
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'bride_name' => 'Siti Nurhaliza, S.E.',
            'bride_nickname' => 'Siti',
            'bride_parents' => 'Bpk. Ahmad & Ibu Fatimah',
            'bride_instagram' => 'siti_official',
            'groom_name' => 'Muhammad Rizky, S.Kom.',
            'groom_nickname' => 'Rizky',
            'groom_parents' => 'Bpk. Hendra & Ibu Dewi',
            'groom_instagram' => 'rizky_official',
            'story' => 'Perjalanan cinta kami bersemi dari persahabatan indah.',
            'music_url' => 'https://example.com/ambient-music.mp3',
            'venue_name' => 'Grand Ballroom Heritage',
            'venue_address' => 'Jl. Sudirman No. 100, Jakarta Pusat',
            'venue_maps_url' => 'https://maps.google.com/?q=Heritage',
            'wedding_date' => now()->addDays(45),
            'sections_config' => [
                'quote' => ['allowed' => true, 'enabled' => true, 'title' => 'Ayat Suci'],
                'story' => ['allowed' => true, 'enabled' => true, 'title' => 'Kisah Kasih'],
                'countdown' => ['allowed' => true, 'enabled' => true, 'title' => 'Hitung Mundur'],
                'events' => ['allowed' => true, 'enabled' => true, 'title' => 'Rangkaian Acara'],
                'location' => ['allowed' => true, 'enabled' => true, 'title' => 'Lokasi Acara'],
                'gallery' => ['allowed' => true, 'enabled' => true, 'title' => 'Galeri Foto'],
                'gift' => ['allowed' => true, 'enabled' => true, 'title' => 'Tanda Kasih'],
                'rsvp' => ['allowed' => true, 'enabled' => true, 'title' => 'Konfirmasi Kehadiran'],
                'guestbook' => ['allowed' => true, 'enabled' => true, 'title' => 'Buku Tamu'],
                'music' => ['allowed' => true, 'enabled' => true, 'title' => 'Musik'],
            ],
        ]);

        Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Akad Nikah Utama',
            'start_time' => now()->addDays(45)->setHour(8)->setMinute(0),
        ]);

        GalleryPhoto::factory()->create([
            'couple_id' => $couple->id,
            'caption' => 'Prewedding Sweet Memories',
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'bank_name' => 'Bank Mandiri',
            'account_number' => '1234567890123',
            'account_name' => 'Muhammad Rizky',
        ]);

        $response = $this->get(route('invite.show', [
            'couple' => $couple,
            'to' => 'Bpk. Susanto & Ibu',
        ]));

        $response->assertOk();
        $response->assertSee('Siti Nurhaliza, S.E.');
        $response->assertSee('Muhammad Rizky, S.Kom.');
        $response->assertSee('Bpk. Susanto &amp; Ibu', false);
        $response->assertSee('Grand Ballroom Heritage');
        $response->assertSee('Perjalanan cinta kami bersemi');
        $response->assertSee('Akad Nikah Utama');
        $response->assertSee('1234567890123');
        $response->assertSee('https://example.com/ambient-music.mp3');
    }

    #[DataProvider('templateSlugProvider')]
    public function test_template_hides_disabled_sections(string $slug): void
    {
        $template = Template::factory()->create([
            'name' => ucwords(str_replace('-', ' ', $slug)),
            'slug' => $slug,
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'story' => 'Cerita rahasia yang dinonaktifkan.',
            'music_url' => 'https://example.com/secret.mp3',
            'sections_config' => [
                'quote' => ['allowed' => true, 'enabled' => false, 'title' => 'Ayat Suci'],
                'story' => ['allowed' => true, 'enabled' => false, 'title' => 'Kisah Kasih'],
                'countdown' => ['allowed' => true, 'enabled' => false, 'title' => 'Hitung Mundur'],
                'events' => ['allowed' => true, 'enabled' => false, 'title' => 'Rangkaian Acara'],
                'location' => ['allowed' => true, 'enabled' => false, 'title' => 'Lokasi Acara'],
                'gallery' => ['allowed' => true, 'enabled' => false, 'title' => 'Galeri Foto'],
                'gift' => ['allowed' => true, 'enabled' => false, 'title' => 'Tanda Kasih'],
                'rsvp' => ['allowed' => true, 'enabled' => false, 'title' => 'Konfirmasi Kehadiran'],
                'guestbook' => ['allowed' => true, 'enabled' => false, 'title' => 'Buku Tamu'],
                'music' => ['allowed' => true, 'enabled' => false, 'title' => 'Musik'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertDontSee('Cerita rahasia yang dinonaktifkan.');
        $response->assertDontSee('https://example.com/secret.mp3');
    }
}
