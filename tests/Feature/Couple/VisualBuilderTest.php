<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\PlanTier;
use App\Models\Template;
use App\Models\User;
use Database\Seeders\PlanTierSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VisualBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PlanTierSeeder::class);
        Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']);
    }

    public function test_guest_cannot_access_visual_builder(): void
    {
        $couple = Couple::factory()->create();

        $response = $this->get(route('couple.builder.index', $couple));
        $response->assertRedirect(route('login'));
    }

    public function test_couple_can_access_visual_builder_page(): void
    {
        $template = Template::first();
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'plan' => 'free',
        ]);

        $response = $this->actingAs($user)->get(route('couple.builder.index', $couple));

        $response->assertOk();
        $response->assertSee('temanhidup-live-builder');
        $response->assertSee('Mode Edit');
        $response->assertSee('Pratinjau Tamu');
        $response->assertSee('Tema &amp; Font', false);
    }

    public function test_couple_can_access_serenity_blossom_template_in_builder_mode(): void
    {
        $template = Template::factory()->create(['slug' => 'serenity-blossom', 'name' => 'Serenity Blossom']);
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
        ]);

        $response = $this->actingAs($user)->get(route('couple.builder.index', $couple));

        $response->assertOk();
        $response->assertSee($couple->bride_name);
        $response->assertSee($couple->groom_name);
        $response->assertSee('temanhidup-live-builder');
        $response->assertSee('data-builder-section', false);
        $response->assertSee('data-builder-field', false);
    }

    public function test_couple_can_update_text_fields_via_ajax(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'field' => 'bride_name',
            'value' => 'Siti Nurhaliza, S.Hum',
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'field' => 'bride_name',
            'value' => 'Siti Nurhaliza, S.Hum',
        ]);

        $couple->refresh();
        $this->assertSame('Siti Nurhaliza, S.Hum', $couple->bride_name);
    }

    public function test_couple_can_update_maps_url_and_automatically_extracts_coordinates(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        $mapsUrl = 'https://www.google.com/maps/place/Grand+Ballroom/@-6.195000,106.823000,17z';

        $response = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'field' => 'venue_maps_url',
            'value' => $mapsUrl,
        ]);

        $response->assertOk();
        $couple->refresh();

        $this->assertSame($mapsUrl, $couple->venue_maps_url);
        $this->assertEquals(-6.195000, $couple->venue_lat);
        $this->assertEquals(106.823000, $couple->venue_lng);
    }

    public function test_couple_can_upload_and_remove_photos_via_ajax(): void
    {
        Storage::fake('public');

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        $brideFile = UploadedFile::fake()->image('bride.jpg', 600, 800);

        // 1. Upload photo
        $uploadResponse = $this->actingAs($user)->post(route('couple.builder.upload-photo', $couple), [
            'photo_type' => 'bride_photo',
            'photo' => $brideFile,
        ], ['Accept' => 'application/json']);

        $uploadResponse->assertOk();
        $uploadResponse->assertJson(['success' => true]);

        $couple->refresh();
        $this->assertNotNull($couple->bride_photo);
        Storage::disk('public')->assertExists($couple->bride_photo);

        // 2. Remove photo
        $removeResponse = $this->actingAs($user)->postJson(route('couple.builder.remove-photo', $couple), [
            'photo_type' => 'bride_photo',
        ]);

        $removeResponse->assertOk();
        $removeResponse->assertJson(['success' => true]);

        $couple->refresh();
        $this->assertNull($couple->bride_photo);
    }

    public function test_couple_can_toggle_sections_and_update_titles_via_ajax(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        // Toggle section
        $response = $this->actingAs($user)->postJson(route('couple.builder.toggle-section', $couple), [
            'section_key' => 'story',
            'enabled' => 1,
            'title' => 'Perjalanan Cinta Indah',
            'subtitle' => 'Kisah Kasih Abadi',
            'content' => 'Awal mula kami bertemu di bangku kuliah...',
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $couple->refresh();
        $this->assertTrue($couple->hasSection('story'));
        $this->assertSame('Perjalanan Cinta Indah', $couple->getSectionTitle('story'));
        $this->assertSame('Kisah Kasih Abadi', $couple->getSectionSubtitle('story'));
        $this->assertSame('Awal mula kami bertemu di bangku kuliah...', $couple->getSectionContent('story'));
    }

    public function test_couple_can_update_section_subtitle_and_content_inline_via_ajax(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        // 1. Update subtitle inline
        $response1 = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'section_key' => 'quote',
            'part' => 'subtitle',
            'value' => 'Untaian Doa Suci',
        ]);
        $response1->assertOk();
        $response1->assertJson(['success' => true, 'part' => 'subtitle']);

        // 2. Update content inline
        $response2 = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'section_key' => 'profile',
            'part' => 'content',
            'value' => 'Dengan penuh kebahagiaan dan rasa syukur...',
        ]);
        $response2->assertOk();
        $response2->assertJson(['success' => true, 'part' => 'content']);

        $couple->refresh();
        $this->assertSame('Untaian Doa Suci', $couple->getSectionSubtitle('quote'));
        $this->assertSame('Dengan penuh kebahagiaan dan rasa syukur...', $couple->getSectionContent('profile'));
    }

    public function test_couple_can_update_theme_styling_via_ajax(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->postJson(route('couple.builder.update-theme', $couple), [
            'primary_color' => '#d97706',
            'secondary_color' => '#fef3c7',
            'accent_color' => '#92400e',
            'font_family' => 'Playfair Display',
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $couple->refresh();
        $this->assertNotNull($couple->theme);
        $this->assertSame('#d97706', $couple->theme->primary_color);
        $this->assertSame('Playfair Display', $couple->theme->font_family);
    }

    public function test_couple_can_update_video_and_footer_sections_inline(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        // 1. Update video section subtitle & title
        $response1 = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'section_key' => 'video',
            'part' => 'title',
            'value' => 'Video Kisah Kami',
        ]);
        $response1->assertOk();

        // 2. Update footer section content
        $response2 = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'section_key' => 'footer',
            'part' => 'content',
            'value' => 'Terima kasih yang tulus atas kehadiran dan doa restu Anda.',
        ]);
        $response2->assertOk();

        $couple->refresh();
        $this->assertSame('Video Kisah Kami', $couple->getSectionTitle('video'));
        $this->assertSame('Terima kasih yang tulus atas kehadiran dan doa restu Anda.', $couple->getSectionContent('footer'));
    }

    public function test_couple_can_update_and_sanitize_instagram_handles(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        // 1. Update bride instagram with @
        $response1 = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'field' => 'bride_instagram',
            'value' => '@jkw_official',
        ]);
        $response1->assertOk();

        // 2. Update groom instagram with URL
        $response2 = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'field' => 'groom_instagram',
            'value' => 'https://instagram.com/budi_santoso',
        ]);
        $response2->assertOk();

        $couple->refresh();
        $this->assertSame('jkw_official', $couple->bride_instagram);
        $this->assertSame('budi_santoso', $couple->groom_instagram);
        $this->assertSame('jkw_official', $couple->bride_instagram_clean);
        $this->assertSame('budi_santoso', $couple->groom_instagram_clean);
    }

    public function test_visual_builder_is_forbidden_if_tier_disallows_it(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        // Admin disables visual builder on free tier
        PlanTier::where('code', 'free')->update(['can_visual_builder' => false]);

        $response = $this->actingAs($user)->get(route('couple.builder.index', $couple));

        $response->assertRedirect(route('couple.dashboard', $couple));
        $response->assertSessionHas('error');
    }

    public function test_couple_can_reorder_sections_via_ajax(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        $customOrder = [
            'events',
            'gallery',
            'quote',
            'profile',
            'countdown',
            'location',
            'story',
            'video',
            'gift',
            'rsvp',
            'guestbook',
            'footer',
        ];

        $response = $this->actingAs($user)->postJson(route('couple.builder.reorder-sections', $couple), [
            'order' => $customOrder,
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'order' => $customOrder,
        ]);

        $couple->refresh();
        $this->assertSame($customOrder, $couple->getOrderedSections());
    }

    public function test_reordering_with_missing_or_invalid_keys_is_sanitized_safely(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
        ]);

        // Provide partial and invalid keys
        $response = $this->actingAs($user)->postJson(route('couple.builder.reorder-sections', $couple), [
            'order' => ['gallery', 'non_existent_section', 'events'],
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $couple->refresh();
        $ordered = $couple->getOrderedSections();

        // gallery and events should be first, and remaining valid sections appended
        $this->assertSame('gallery', $ordered[0]);
        $this->assertSame('events', $ordered[1]);
        $this->assertNotContains('non_existent_section', $ordered);
        $this->assertCount(count(Couple::defaultSections()) - 1, $ordered); // minus music which is audio
    }

    public function test_builder_renders_safely_when_spouse_names_are_empty_and_shows_quick_setup_modal(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'bride_name' => 'Sarah Putri',
            'bride_nickname' => 'Sarah',
            'groom_name' => 'Pasangan',
            'groom_nickname' => null,
        ]);

        $this->assertTrue($couple->hasUnconfiguredSpouseNames());

        $response = $this->actingAs($user)->get(route('couple.builder.index', $couple));

        $response->assertOk();
        $response->assertSee('showQuickSetupModal: true', false);
        $response->assertSee('Selamat Datang di Visual Builder!');
        $response->assertSee('Nama Mempelai Wanita (Bride)');
        $response->assertSee('Nama Mempelai Pria (Groom)');
    }

    public function test_couple_can_save_quick_setup_names_via_builder_ajax(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'bride_name' => 'Sarah Putri',
            'groom_name' => 'Pasangan',
        ]);

        $response1 = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'field' => 'bride_name',
            'value' => 'Siti Nurhaliza',
        ]);
        $response1->assertOk()->assertJson(['success' => true]);

        $response2 = $this->actingAs($user)->postJson(route('couple.builder.update-field', $couple), [
            'field' => 'groom_name',
            'value' => 'Muhammad Rizky',
        ]);
        $response2->assertOk()->assertJson(['success' => true]);

        $couple->refresh();
        $this->assertSame('Siti Nurhaliza', $couple->bride_name);
        $this->assertSame('Muhammad Rizky', $couple->groom_name);
        $this->assertFalse($couple->hasUnconfiguredSpouseNames());
    }
}
