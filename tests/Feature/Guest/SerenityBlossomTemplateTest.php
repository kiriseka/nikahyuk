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

class SerenityBlossomTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_serenity_blossom_template_renders_successfully(): void
    {
        $template = Template::factory()->create([
            'name' => 'Serenity Blossom',
            'slug' => 'serenity-blossom',
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'bride_name' => 'Aurelia Jasmine, S.Ked',
            'bride_nickname' => 'Aurel',
            'bride_parents' => 'Putri tercinta Bpk. Ir. Hendrawan & Ibu Farida',
            'bride_instagram' => '@aureliajasmine',
            'groom_name' => 'Adrian Pratama, S.T.',
            'groom_nickname' => 'Adrian',
            'groom_parents' => 'Putra pertama Bpk. H. Bambang & Ibu Sulistyo',
            'groom_instagram' => 'adrian_pratama',
            'story' => 'Pertemuan manis di bangku kuliah hingga melangkah ke jenjang pelaminan yang suci.',
            'music_url' => 'https://example.com/serenity-song.mp3',
            'venue_name' => 'The Glass House Garden',
            'venue_address' => 'Jl. Senopati No. 88, Kebayoran Baru, Jakarta Selatan',
            'venue_maps_url' => 'https://maps.app.goo.gl/testblossom',
            'wedding_date' => now()->addDays(30),
            'sections_config' => [
                'story' => ['allowed' => true, 'enabled' => true, 'title' => 'Cerita Cinta'],
                'countdown' => ['allowed' => true, 'enabled' => true, 'title' => 'Hari Bahagia'],
                'events' => ['allowed' => true, 'enabled' => true, 'title' => 'Rangkaian Acara'],
                'location' => ['allowed' => true, 'enabled' => true, 'title' => 'Lokasi Acara'],
                'gallery' => ['allowed' => true, 'enabled' => true, 'title' => 'Galeri Kenangan'],
                'gift' => ['allowed' => true, 'enabled' => true, 'title' => 'Tanda Kasih & Hadiah'],
                'rsvp' => ['allowed' => true, 'enabled' => true, 'title' => 'Konfirmasi Kehadiran'],
                'guestbook' => ['allowed' => true, 'enabled' => true, 'title' => 'Untaian Doa'],
                'music' => ['allowed' => true, 'enabled' => true, 'title' => 'Lagu Latar'],
            ],
        ]);

        Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Akad Nikah Romantis',
            'start_time' => now()->addDays(30)->setHour(9)->setMinute(0),
        ]);

        GalleryPhoto::factory()->create([
            'couple_id' => $couple->id,
            'caption' => 'Prewedding Moment in Kyoto',
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'type' => 'bank_transfer',
            'bank_name' => 'BCA',
            'account_number' => '8800112233',
            'account_name' => 'Aurelia Jasmine',
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'type' => 'address',
            'bank_name' => 'Kado Fisik Rumah Baru',
            'account_name' => 'Adrian & Aurel',
            'phone_number' => '08123456789',
            'address' => 'Jl. Melati Residence Blok C No. 5',
        ]);

        $response = $this->get(route('invite.show', [
            'couple' => $couple,
            'to' => 'Bapak Hendra & Keluarga',
        ]));

        $response->assertOk();
        $response->assertSee('Aurelia Jasmine, S.Ked');
        $response->assertSee('Aurel');
        $response->assertSee('Putri tercinta Bpk. Ir. Hendrawan & Ibu Farida');
        $response->assertSee('@aureliajasmine');
        $response->assertSee('Adrian Pratama, S.T.');
        $response->assertSee('Adrian');
        $response->assertSee('Putra pertama Bpk. H. Bambang & Ibu Sulistyo');
        $response->assertSee('@adrian_pratama');
        $response->assertSee('Bapak Hendra &amp; Keluarga', false);
        $response->assertSee('Buka Undangan');
        $response->assertSee('Akad Nikah Romantis');
        $response->assertSee('The Glass House Garden');
        $response->assertSee('https://maps.app.goo.gl/testblossom');
        $response->assertSee('Pertemuan manis di bangku kuliah');
        $response->assertSee('Prewedding Moment in Kyoto');
        $response->assertSee('8800112233');
        $response->assertSee('Kado Fisik Rumah Baru');
        $response->assertSee('Jl. Melati Residence Blok C No. 5');
        $response->assertSee('https://example.com/serenity-song.mp3');
    }

    public function test_serenity_blossom_respects_modular_toggles(): void
    {
        $template = Template::factory()->create([
            'name' => 'Serenity Blossom',
            'slug' => 'serenity-blossom',
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'story' => 'Kisah tersembunyi',
            'music_url' => 'https://example.com/test.mp3',
            'sections_config' => [
                'story' => ['allowed' => true, 'enabled' => false, 'title' => 'Story Hidden'],
                'countdown' => ['allowed' => true, 'enabled' => false, 'title' => 'Countdown Hidden'],
                'events' => ['allowed' => true, 'enabled' => false, 'title' => 'Events Hidden'],
                'gallery' => ['allowed' => true, 'enabled' => false, 'title' => 'Gallery Hidden'],
                'gift' => ['allowed' => true, 'enabled' => false, 'title' => 'Gift Hidden'],
                'rsvp' => ['allowed' => true, 'enabled' => false, 'title' => 'RSVP Hidden'],
                'guestbook' => ['allowed' => true, 'enabled' => false, 'title' => 'Guestbook Hidden'],
                'music' => ['allowed' => true, 'enabled' => false, 'title' => 'Music Hidden'],
            ],
        ]);

        $response = $this->get(route('invite.show', $couple));

        $response->assertOk();
        $response->assertDontSee('Story Hidden');
        $response->assertDontSee('Kisah tersembunyi');
        $response->assertDontSee('Countdown Hidden');
        $response->assertDontSee('Gallery Hidden');
        $response->assertDontSee('Gift Hidden');
        $response->assertDontSee('https://example.com/test.mp3');
        $response->assertDontSee('<audio id="ambient-audio"', false);
    }
}
