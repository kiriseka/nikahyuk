<?php

namespace Tests\Feature\Photobooth;

use App\Models\Couple;
use App\Models\PhotoboothFrame;
use App\Models\PhotoboothPhoto;
use App\Models\PlanTier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VirtualPhotoboothTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_and_bronze_tiers_cannot_use_photobooth(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $freeCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
            'is_active' => true,
        ]);

        $this->assertFalse($freeCouple->canUsePhotobooth());

        $response = $this->actingAs($user)->get(route('couple.photobooth.index', $freeCouple));
        $response->assertOk();
        $response->assertSee('Fitur Eksklusif Silver &amp; Gold VIP', false);

        // Uploading frame should be blocked
        $photo = UploadedFile::fake()->image('frame.png');
        $postResponse = $this->actingAs($user)->post(route('couple.photobooth.frames.store', $freeCouple), [
            'name' => 'Frame Test',
            'aspect_ratio' => '1:1',
            'frame' => $photo,
        ]);

        $postResponse->assertRedirect(route('couple.photobooth.index', $freeCouple));
        $postResponse->assertSessionHas('show_upsell');
    }

    public function test_silver_and_gold_tiers_can_access_photobooth(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $silverCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $this->assertTrue($silverCouple->canUsePhotobooth());

        $response = $this->actingAs($user)->get(route('couple.photobooth.index', $silverCouple));
        $response->assertOk();
        $response->assertSee('Koleksi Frame Twibbon Kustom');
        $response->assertSee('Cetak QR Meja');
    }

    public function test_couple_can_upload_and_delete_custom_twibbon_frame(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $frameFile = UploadedFile::fake()->image('floral_gold.png', 1080, 1080);

        $response = $this->actingAs($user)->post(route('couple.photobooth.frames.store', $couple), [
            'name' => 'Floral Gold Frame',
            'aspect_ratio' => '1:1',
            'frame' => $frameFile,
        ]);

        $response->assertRedirect(route('couple.photobooth.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('photobooth_frames', [
            'couple_id' => $couple->id,
            'name' => 'Floral Gold Frame',
            'aspect_ratio' => '1:1',
        ]);

        $frame = $couple->photoboothFrames()->first();
        Storage::disk('public')->assertExists($frame->frame_path);

        // Delete frame
        $deleteResponse = $this->actingAs($user)->delete(route('couple.photobooth.frames.destroy', [$couple, $frame]));
        $deleteResponse->assertRedirect(route('couple.photobooth.index', $couple));
        $this->assertDatabaseMissing('photobooth_frames', ['id' => $frame->id]);
        Storage::disk('public')->assertMissing($frame->frame_path);
    }

    public function test_silver_tier_cannot_exceed_max_frames_limit(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $silverCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver', // limit is 3 frames
            'is_active' => true,
        ]);

        PhotoboothFrame::factory()->count(3)->create([
            'couple_id' => $silverCouple->id,
        ]);

        $this->assertFalse($silverCouple->canAddPhotoboothFrame(1));

        $frameFile = UploadedFile::fake()->image('extra_frame.png');
        $response = $this->actingAs($user)->post(route('couple.photobooth.frames.store', $silverCouple), [
            'name' => 'Extra Frame',
            'aspect_ratio' => '1:1',
            'frame' => $frameFile,
        ]);

        $response->assertRedirect(route('couple.photobooth.index', $silverCouple));
        $response->assertSessionHas('show_upsell');
        $this->assertEquals(3, $silverCouple->photoboothFrames()->count());
    }

    public function test_guest_can_access_studio_and_submit_photo_via_ajax(): void
    {
        Storage::fake('public');

        $couple = Couple::factory()->create([
            'plan' => 'silver',
            'is_active' => true,
        ]);

        // 1. Visit Studio
        $studioResponse = $this->get(route('photobooth.studio', $couple));
        $studioResponse->assertOk();
        $studioResponse->assertSee('Virtual Photobooth');

        // 2. Submit Base64 Photo
        $fakeBase64 = 'data:image/jpeg;base64,'.base64_encode('fake-jpeg-binary-data');

        $submitResponse = $this->postJson(route('photobooth.submit', $couple), [
            'guest_name' => 'Budi Santoso & Istri',
            'caption' => 'Selamat menempuh hidup baru ya!',
            'photo_data' => $fakeBase64,
        ]);

        $submitResponse->assertOk();
        $submitResponse->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('photobooth_photos', [
            'couple_id' => $couple->id,
            'guest_name' => 'Budi Santoso & Istri',
            'caption' => 'Selamat menempuh hidup baru ya!',
        ]);

        $photo = $couple->photoboothPhotos()->first();
        Storage::disk('public')->assertExists($photo->photo_path);
    }

    public function test_guest_submission_blocked_when_photos_limit_reached(): void
    {
        $couple = Couple::factory()->create([
            'plan' => 'silver',
            'is_active' => true,
        ]);

        // Mock tier limit for test
        PlanTier::updateOrCreate(
            ['code' => 'silver'],
            [
                'name' => 'Silver / Pro',
                'price' => 99000,
                'can_photobooth' => true,
                'max_photobooth_photos' => 2,
            ]
        );

        PhotoboothPhoto::factory()->count(2)->create([
            'couple_id' => $couple->id,
        ]);

        $this->assertFalse($couple->canReceivePhotoboothPhoto(1));

        $fakeBase64 = 'data:image/jpeg;base64,'.base64_encode('fake-jpeg-binary-data');
        $submitResponse = $this->postJson(route('photobooth.submit', $couple), [
            'guest_name' => 'Tamu Kelebihan Kuota',
            'photo_data' => $fakeBase64,
        ]);

        $submitResponse->assertStatus(422);
        $submitResponse->assertJson([
            'success' => false,
        ]);
    }

    public function test_couple_can_toggle_approval_and_delete_guest_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $photo = PhotoboothPhoto::factory()->create([
            'couple_id' => $couple->id,
            'guest_name' => 'Sarah Wijaya',
            'is_approved' => true,
            'photo_path' => 'photobooth_photos/sarah.jpg',
        ]);

        Storage::disk('public')->put('photobooth_photos/sarah.jpg', 'fake-image');

        // Toggle approval
        $toggleResponse = $this->actingAs($user)->patch(route('couple.photobooth.photos.toggle', [$couple, $photo]));
        $toggleResponse->assertRedirect(route('couple.photobooth.index', $couple));
        $photo->refresh();
        $this->assertFalse($photo->is_approved);

        // Delete photo
        $deleteResponse = $this->actingAs($user)->delete(route('couple.photobooth.photos.destroy', [$couple, $photo]));
        $deleteResponse->assertRedirect(route('couple.photobooth.index', $couple));
        $this->assertDatabaseMissing('photobooth_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing('photobooth_photos/sarah.jpg');
    }

    public function test_couple_can_download_photos_zip_archive(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $photo = PhotoboothPhoto::factory()->create([
            'couple_id' => $couple->id,
            'guest_name' => 'Bambang',
            'photo_path' => 'photobooth_photos/photo1.jpg',
            'is_approved' => true,
        ]);

        Storage::disk('public')->put('photobooth_photos/photo1.jpg', 'dummy-jpg-bytes');

        $response = $this->actingAs($user)->get(route('couple.photobooth.export-zip', $couple));
        $response->assertOk();
        $this->assertEquals('application/zip', $response->headers->get('content-type'));
    }

    public function test_admin_can_update_photobooth_plan_tier_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tier = PlanTier::factory()->create([
            'code' => 'silver',
            'name' => 'Silver / Pro',
            'price' => 99000,
            'can_photobooth' => false,
            'max_photobooth_frames' => 2,
            'max_photobooth_photos' => 100,
        ]);

        $this->actingAs($admin)->put(route('admin.plan-tiers.update', $tier), [
            'name' => $tier->name,
            'price' => $tier->price,
            'can_photobooth' => 1,
            'max_photobooth_frames' => 5,
            'max_photobooth_photos' => 200,
        ]);

        $tier->refresh();
        $this->assertTrue($tier->can_photobooth);
        $this->assertEquals(5, $tier->max_photobooth_frames);
        $this->assertEquals(200, $tier->max_photobooth_photos);
    }

    public function test_couple_can_toggle_frame_active_status(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $frame = PhotoboothFrame::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Rustic Floral',
            'aspect_ratio' => '4:5',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->patch(route('couple.photobooth.frames.toggle', [$couple, $frame]));
        $response->assertRedirect(route('couple.photobooth.index', $couple));
        $response->assertSessionHas('success');

        $frame->refresh();
        $this->assertFalse($frame->is_active);

        // Toggle back to active
        $response2 = $this->actingAs($user)->patch(route('couple.photobooth.frames.toggle', [$couple, $frame]));
        $response2->assertRedirect(route('couple.photobooth.index', $couple));
        $frame->refresh();
        $this->assertTrue($frame->is_active);
    }

    public function test_couple_can_upload_frames_with_various_aspect_ratios(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'gold',
            'is_active' => true,
        ]);

        // Upload 4:5
        $file45 = UploadedFile::fake()->image('story_4_5.png', 1080, 1350);
        $res45 = $this->actingAs($user)->post(route('couple.photobooth.frames.store', $couple), [
            'name' => 'Instagram Portrait 4:5',
            'aspect_ratio' => '4:5',
            'frame' => $file45,
        ]);
        $res45->assertRedirect(route('couple.photobooth.index', $couple));
        $this->assertDatabaseHas('photobooth_frames', [
            'couple_id' => $couple->id,
            'name' => 'Instagram Portrait 4:5',
            'aspect_ratio' => '4:5',
        ]);

        // Upload 9:16
        $file916 = UploadedFile::fake()->image('story_9_16.png', 1080, 1920);
        $res916 = $this->actingAs($user)->post(route('couple.photobooth.frames.store', $couple), [
            'name' => 'Story Fullscreen 9:16',
            'aspect_ratio' => '9:16',
            'frame' => $file916,
        ]);
        $res916->assertRedirect(route('couple.photobooth.index', $couple));
        $this->assertDatabaseHas('photobooth_frames', [
            'couple_id' => $couple->id,
            'name' => 'Story Fullscreen 9:16',
            'aspect_ratio' => '9:16',
        ]);
    }

    public function test_guest_studio_renders_frames_and_presets(): void
    {
        $couple = Couple::factory()->create([
            'plan' => 'silver',
            'is_active' => true,
        ]);

        PhotoboothFrame::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Boho Chic Frame',
            'aspect_ratio' => '9:16',
            'is_active' => true,
        ]);

        $response = $this->get(route('photobooth.studio', $couple));
        $response->assertOk();
        $response->assertSee('Boho Chic Frame');
        $response->assertSee('9:16');
        $response->assertSee('Gold Luxury');
        $response->assertSee('Modern Minimal');
    }
}
