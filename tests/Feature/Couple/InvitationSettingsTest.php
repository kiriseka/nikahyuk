<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\MusicTrack;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvitationSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_invitation_settings_page(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
        ]);

        $response = $this->actingAs($user)->get(route('couple.invitation-settings.edit', $couple));

        $response->assertOk();
        $response->assertSee('Pengaturan Mempelai &amp; Undangan', false);
        $response->assertSee('Mempelai Wanita (Bride)');
        $response->assertSee('Mempelai Pria (Groom)');
        $response->assertSee('Nama Orang Tua / Keterangan Keluarga');
        $response->assertSee('Akun Instagram');
    }

    public function test_couple_can_update_profile_parents_instagram_and_photos(): void
    {
        Storage::fake('public');

        $template = Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'story' => 'Ini adalah kisah cinta kami yang sangat indah.',
        ]);

        $brideFile = UploadedFile::fake()->image('bride.jpg', 600, 800);
        $groomFile = UploadedFile::fake()->image('groom.png', 600, 800);
        $coupleFile = UploadedFile::fake()->image('couple.webp', 1000, 1200);

        $musicTrack = MusicTrack::factory()->create(['title' => 'Lagu Cinta']);

        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => 'Siti Sarah Azhari, S.Kom',
            'bride_nickname' => 'Sarah',
            'bride_parents' => 'Putri tercinta Bpk. Ahmad & Ibu Siti',
            'bride_instagram' => '@sarah_azhari',
            'bride_photo' => $brideFile,

            'groom_name' => 'Muhammad Radityo, S.T.',
            'groom_nickname' => 'Radit',
            'groom_parents' => 'Putra pertama Bpk. Hendra & Ibu Dewi',
            'groom_instagram' => 'radityo_baskoro',
            'groom_photo' => $groomFile,

            'couple_photo' => $coupleFile,

            'wedding_date' => '2026-11-20',
            'venue_name' => 'Grand Ballroom Hotel Mulia',
            'venue_address' => 'Jl. Asia Afrika Senayan Jakarta',
            'venue_lat' => -6.219500,
            'venue_lng' => 106.800000,
            'music_mode' => 'library',
            'music_track_id' => $musicTrack->id,
            'sections' => [
                'story' => '1',
                'countdown' => '1',
                'events' => '1',
                'location' => '1',
                'gallery' => '0',
                'gift' => '0',
                'rsvp' => '1',
                'guestbook' => '1',
                'music' => '1',
            ],
            'section_titles' => [
                'story' => 'Kisah Kasih Kami',
            ],
        ]);

        $response->assertRedirect(route('couple.invitation-settings.edit', $couple));
        $response->assertSessionHas('success');

        $couple->refresh();
        $this->assertSame('Siti Sarah Azhari, S.Kom', $couple->bride_name);
        $this->assertSame('Sarah', $couple->bride_nickname);
        $this->assertSame('Putri tercinta Bpk. Ahmad & Ibu Siti', $couple->bride_parents);
        $this->assertSame('@sarah_azhari', $couple->bride_instagram);
        $this->assertSame('sarah_azhari', $couple->bride_instagram_clean);
        $this->assertNotNull($couple->bride_photo);
        Storage::disk('public')->assertExists($couple->bride_photo);

        $this->assertSame('Muhammad Radityo, S.T.', $couple->groom_name);
        $this->assertSame('Radit', $couple->groom_nickname);
        $this->assertSame('Putra pertama Bpk. Hendra & Ibu Dewi', $couple->groom_parents);
        $this->assertSame('radityo_baskoro', $couple->groom_instagram);
        $this->assertSame('radityo_baskoro', $couple->groom_instagram_clean);
        $this->assertNotNull($couple->groom_photo);
        Storage::disk('public')->assertExists($couple->groom_photo);

        $this->assertNotNull($couple->couple_photo);
        Storage::disk('public')->assertExists($couple->couple_photo);
        $this->assertNotNull($couple->couple_photo_url);

        $this->assertSame('2026-11-20', $couple->wedding_date->format('Y-m-d'));
        $this->assertSame('Grand Ballroom Hotel Mulia', $couple->venue_name);
        $this->assertSame('Ini adalah kisah cinta kami yang sangat indah.', $couple->story);
        $this->assertSame($musicTrack->audio_url, $couple->music_url);
        $this->assertTrue($couple->hasSection('story'));
        $this->assertFalse($couple->hasSection('gallery'));
    }

    public function test_couple_can_remove_profile_and_couple_photos(): void
    {
        Storage::fake('public');

        $user = User::factory()->couple()->create();
        $bridePath = 'couples/1/bride_test.webp';
        $couplePath = 'couples/1/couple_test.webp';
        Storage::disk('public')->put($bridePath, 'dummy-bride-photo');
        Storage::disk('public')->put($couplePath, 'dummy-couple-photo');

        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'bride_photo' => $bridePath,
            'couple_photo' => $couplePath,
        ]);

        $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => $couple->bride_name,
            'groom_name' => $couple->groom_name,
            'remove_bride_photo' => '1',
            'remove_couple_photo' => '1',
        ]);

        $couple->refresh();
        $this->assertNull($couple->bride_photo);
        $this->assertNull($couple->couple_photo);
        Storage::disk('public')->assertMissing($bridePath);
        Storage::disk('public')->assertMissing($couplePath);
    }

    public function test_couple_cannot_enable_section_or_edit_content_if_disallowed_by_admin(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'story' => 'Cerita awal',
            'sections_config' => [
                'story' => ['allowed' => false, 'enabled' => false, 'title' => 'Cerita Cinta'],
            ],
        ]);

        // Attempt to enable story and update story text
        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => $couple->bride_name,
            'groom_name' => $couple->groom_name,
            'story' => 'Cerita baru yang tidak diizinkan admin',
            'sections' => [
                'story' => '1',
            ],
        ]);

        $response->assertRedirect(route('couple.invitation-settings.edit', $couple));

        $couple->refresh();
        $this->assertFalse($couple->hasSection('story'));
        $this->assertSame('Cerita awal', $couple->story, 'Story text should not change when disallowed by Admin');
    }

    public function test_couple_cannot_change_their_own_template_id(): void
    {
        $template1 = Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
        $template2 = Template::factory()->create(['slug' => 'rustic', 'name' => 'Rustic']);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template1->id,
        ]);

        // Attempt to maliciously inject template_id
        $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => $couple->bride_name,
            'groom_name' => $couple->groom_name,
            'story' => 'Updated story',
            'template_id' => $template2->id,
        ]);

        $couple->refresh();
        $this->assertSame($template1->id, $couple->template_id, 'Couple should not be able to change template_id');
    }

    public function test_admin_can_configure_allowed_sections_and_template(): void
    {
        $admin = User::factory()->admin()->create();
        $template1 = Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
        $template2 = Template::factory()->create(['slug' => 'rustic', 'name' => 'Rustic']);

        $coupleUser = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $coupleUser->id,
            'template_id' => $template1->id,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.couples.update', $couple), [
            'name' => $coupleUser->name,
            'email' => $coupleUser->email,
            'bride_name' => 'Dewi Sartika',
            'bride_parents' => 'Putri dari Bpk. Raden S',
            'bride_instagram' => '@dewisartika',
            'groom_name' => 'Raden Mas Danang',
            'groom_parents' => 'Putra dari Bpk. Raden H',
            'groom_instagram' => '@danang_rm',
            'slug' => $couple->slug,
            'plan' => 'premium',
            'template_id' => $template2->id,
            'allowed_sections' => [
                'story' => '0', // Admin disallows story
                'gallery' => '1',
                'gift' => '1',
                'events' => '1',
                'location' => '1',
                'countdown' => '1',
                'rsvp' => '1',
                'guestbook' => '1',
                'music' => '1',
            ],
        ]);

        $response->assertRedirect(route('admin.couples.index'));

        $couple->refresh();
        $this->assertSame('Dewi Sartika', $couple->bride_name);
        $this->assertSame('Putri dari Bpk. Raden S', $couple->bride_parents);
        $this->assertSame('@dewisartika', $couple->bride_instagram);
        $this->assertSame($template2->id, $couple->template_id);
        $this->assertFalse($couple->isSectionAllowed('story'));
        $this->assertFalse($couple->hasSection('story'));
        $this->assertTrue($couple->isSectionAllowed('gallery'));
    }

    public function test_couple_can_select_music_track_from_library(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'music_file' => null,
            'music_track_id' => null,
        ]);

        $track = MusicTrack::factory()->create([
            'title' => 'Romantic Symphony',
            'artist' => 'Beethoven',
        ]);

        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => $couple->bride_name,
            'groom_name' => $couple->groom_name,
            'music_mode' => 'library',
            'music_track_id' => $track->id,
        ]);

        $response->assertRedirect(route('couple.invitation-settings.edit', $couple));
        $couple->refresh();

        $this->assertSame($track->id, $couple->music_track_id);
        $this->assertNull($couple->music_file);
        $this->assertSame($track->audio_url, $couple->music_url);
    }

    public function test_couple_can_upload_custom_music_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        $audioFile = UploadedFile::fake()->create('our_wedding_song.mp3', 2048, 'audio/mpeg');

        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => $couple->bride_name,
            'groom_name' => $couple->groom_name,
            'music_mode' => 'custom',
            'music_file' => $audioFile,
        ]);

        $response->assertRedirect(route('couple.invitation-settings.edit', $couple));
        $couple->refresh();

        $this->assertNotNull($couple->music_file);
        $this->assertNull($couple->music_track_id);
        Storage::disk('public')->assertExists($couple->music_file);
        $this->assertSame(Storage::disk('public')->url($couple->music_file), $couple->music_url);
    }

    public function test_couple_cannot_upload_music_exceeding_size_limit(): void
    {
        Storage::fake('public');
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        // 6MB file (limit is 5MB / 5120KB)
        $largeAudioFile = UploadedFile::fake()->create('too_large.mp3', 6144, 'audio/mpeg');

        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => $couple->bride_name,
            'groom_name' => $couple->groom_name,
            'music_file' => $largeAudioFile,
        ]);

        $response->assertSessionHasErrors('music_file');
    }

    public function test_couple_can_remove_music_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->couple()->create();
        $filePath = 'couples/1/music/custom_song.mp3';
        Storage::disk('public')->put($filePath, 'audio-data');

        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'music_file' => $filePath,
        ]);

        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => $couple->bride_name,
            'groom_name' => $couple->groom_name,
            'remove_music' => '1',
        ]);

        $response->assertRedirect(route('couple.invitation-settings.edit', $couple));
        $couple->refresh();

        $this->assertNull($couple->music_file);
        Storage::disk('public')->assertMissing($filePath);
    }

    public function test_couple_can_save_google_maps_link_and_extract_coordinates(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'venue_lat' => null,
            'venue_lng' => null,
        ]);

        $mapsUrl = 'https://www.google.com/maps/place/Hotel+Indonesia/@-6.195000,106.823000,17z';

        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => $couple->bride_name,
            'groom_name' => $couple->groom_name,
            'venue_name' => 'Hotel Indonesia Kempinski',
            'venue_address' => 'Jl. M.H. Thamrin No. 1, Jakarta',
            'venue_maps_url' => $mapsUrl,
        ]);

        $response->assertRedirect(route('couple.invitation-settings.edit', $couple));
        $couple->refresh();

        $this->assertSame($mapsUrl, $couple->venue_maps_url);
        $this->assertEquals(-6.195000, $couple->venue_lat);
        $this->assertEquals(106.823000, $couple->venue_lng);
        $this->assertSame($mapsUrl, $couple->maps_url);
    }

    public function test_couple_can_customize_event_titles_and_quotes(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => $couple->bride_name,
            'groom_name' => $couple->groom_name,
            'cover_title' => 'The Engagement Of',
            'greeting_badge' => 'Holy Matrimony',
            'quote_arabic' => 'وَمِنْ آيَاتِهِ',
            'quote_content' => 'Kasih itu sabar dan murah hati.',
            'quote_source' => '1 Korintus 13:4',
            'sections' => [
                'quote' => '1',
                'story' => '1',
            ],
            'section_titles' => [
                'quote' => 'Untaian Firman Suci',
            ],
        ]);

        $response->assertRedirect(route('couple.invitation-settings.edit', $couple));
        $couple->refresh();

        $this->assertSame('The Engagement Of', $couple->cover_title);
        $this->assertSame('The Engagement Of', $couple->cover_title_text);
        $this->assertSame('Holy Matrimony', $couple->greeting_badge);
        $this->assertSame('Holy Matrimony', $couple->greeting_badge_text);
        $this->assertSame('Kasih itu sabar dan murah hati.', $couple->quote_content);
        $this->assertSame('1 Korintus 13:4', $couple->quote_source);
        $this->assertTrue($couple->hasSection('quote'));
        $this->assertSame('Untaian Firman Suci', $couple->getSectionTitle('quote'));
    }

    public function test_updating_settings_without_cover_title_or_greeting_badge_preserves_existing_values(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'cover_title' => 'The Engagement Of',
            'greeting_badge' => 'Walimatul Ursy',
        ]);

        $response = $this->actingAs($user)->put(route('couple.invitation-settings.update', $couple), [
            'bride_name' => 'Siti Sarah',
            'groom_name' => 'Radityo Baskoro',
        ]);

        $response->assertRedirect(route('couple.invitation-settings.edit', $couple));
        $couple->refresh();

        $this->assertSame('The Engagement Of', $couple->cover_title);
        $this->assertSame('Walimatul Ursy', $couple->greeting_badge);
    }

    public function test_quote_logic_omits_arabic_when_christian_or_custom_quote_is_set(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'quote_arabic' => null,
            'quote_content' => null,
            'quote_source' => null,
        ]);

        // 1. Initial / unconfigured couple defaults to Islamic Ar-Rum 21
        $this->assertFalse($couple->hasCustomQuote());
        $this->assertNotNull($couple->quote_arabic_text);
        $this->assertStringContainsString('وَمِنْ آيَاتِهِ', $couple->quote_arabic_text);
        $this->assertSame('QS. Ar-Rum: 21', $couple->quote_source_text);

        // 2. Set Christian 1 Korintus quote (no arabic text)
        $couple->update([
            'quote_arabic' => null,
            'quote_content' => 'Kasih itu sabar; kasih itu murah hati.',
            'quote_source' => '1 Korintus 13:4-7',
        ]);

        $this->assertTrue($couple->hasCustomQuote());
        $this->assertNull($couple->quote_arabic_text, 'Arabic text must be null when custom non-Arabic quote is set');
        $this->assertSame('Kasih itu sabar; kasih itu murah hati.', $couple->quote_content_text);
        $this->assertSame('1 Korintus 13:4-7', $couple->quote_source_text);

        // 3. Guest invitation page does not display Arabic text for 1 Korintus
        $response = $this->get(route('invite.show', $couple));
        $response->assertOk();
        $response->assertSee('Kasih itu sabar; kasih itu murah hati.');
        $response->assertSee('1 Korintus 13:4-7');
        $response->assertDontSee('وَمِنْ آيَاتِهِ');
    }
}
