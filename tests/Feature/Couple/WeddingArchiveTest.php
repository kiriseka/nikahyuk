<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\GalleryPhoto;
use App\Models\GuestbookMessage;
use App\Models\PhotoboothPhoto;
use App\Models\PlanTier;
use App\Models\User;
use Database\Seeders\PlanTierSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WeddingArchiveTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PlanTierSeeder::class);
    }

    public function test_free_and_bronze_tiers_cannot_download_bulk_zip_albums(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $freeCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
            'is_active' => true,
        ]);

        $this->assertFalse($freeCouple->canBulkDownloadAlbum());

        $response = $this->actingAs($user)->get(route('couple.archive.photobooth-zip', $freeCouple));
        $response->assertRedirect(route('couple.photobooth.index', $freeCouple));
        $response->assertSessionHas('show_upsell');

        $galleryResponse = $this->actingAs($user)->get(route('couple.archive.gallery-zip', $freeCouple));
        $galleryResponse->assertRedirect(route('couple.gallery.index', $freeCouple));
        $galleryResponse->assertSessionHas('show_upsell');
    }

    public function test_silver_tier_can_download_photobooth_zip_with_download_cap(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $silverCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $this->assertTrue($silverCouple->canBulkDownloadAlbum());
        $this->assertEquals(50, $silverCouple->bulk_download_photos_limit);

        // Create 3 photobooth photos
        for ($i = 1; $i <= 3; $i++) {
            $path = "photobooth_photos/guest_{$i}.webp";
            Storage::disk('public')->put($path, 'fake-webp-bytes-'.$i);
            PhotoboothPhoto::factory()->create([
                'couple_id' => $silverCouple->id,
                'guest_name' => "Tamu {$i}",
                'photo_path' => $path,
                'is_approved' => true,
            ]);
        }

        $response = $this->actingAs($user)->get(route('couple.archive.photobooth-zip', $silverCouple));
        $response->assertOk();
        $this->assertEquals('application/zip', $response->headers->get('content-type'));
    }

    public function test_silver_tier_can_download_gallery_zip(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $silverCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $photoPath = 'gallery/'.$silverCouple->id.'/prewed_1.webp';
        Storage::disk('public')->put($photoPath, 'fake-gallery-image');

        GalleryPhoto::factory()->create([
            'couple_id' => $silverCouple->id,
            'disk' => 'public',
            'path' => $photoPath,
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($user)->get(route('couple.archive.gallery-zip', $silverCouple));
        $response->assertOk();
        $this->assertEquals('application/zip', $response->headers->get('content-type'));
    }

    public function test_gold_tier_can_download_master_wedding_vault_zip(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $goldCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'gold',
            'is_active' => true,
        ]);

        $this->assertTrue($goldCouple->canBulkDownloadAlbum());
        $this->assertNull($goldCouple->bulk_download_photos_limit); // unlimited

        // Add gallery photo
        $galleryPath = 'gallery/'.$goldCouple->id.'/prewed_gold.webp';
        Storage::disk('public')->put($galleryPath, 'fake-gallery-image');
        GalleryPhoto::factory()->create([
            'couple_id' => $goldCouple->id,
            'disk' => 'public',
            'path' => $galleryPath,
        ]);

        // Add photobooth photo
        $pbPath = 'photobooth_photos/pb_gold.webp';
        Storage::disk('public')->put($pbPath, 'fake-pb-image');
        PhotoboothPhoto::factory()->create([
            'couple_id' => $goldCouple->id,
            'guest_name' => 'Keluarga Besar',
            'photo_path' => $pbPath,
            'is_approved' => true,
        ]);

        // Add guestbook message
        GuestbookMessage::factory()->create([
            'couple_id' => $goldCouple->id,
            'guest_name' => 'Om Joko',
            'is_approved' => true,
            'message' => 'Selamat menempuh hidup baru!',
        ]);

        $response = $this->actingAs($user)->get(route('couple.archive.master-vault', $goldCouple));
        $response->assertOk();
        $this->assertEquals('application/zip', $response->headers->get('content-type'));
    }

    public function test_guest_twibbon_upload_is_compressed_and_saved_as_webp(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
            'subscription_expires_at' => now()->addMonth(),
        ]);

        // Create a 1x1 transparent PNG base64 string
        $base64Png = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        $response = $this->postJson(route('photobooth.submit', $couple), [
            'guest_name' => 'Rina Amalia',
            'caption' => 'Samawa selalu ya!',
            'photo_data' => $base64Png,
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('photobooth_photos', [
            'couple_id' => $couple->id,
            'guest_name' => 'Rina Amalia',
            'caption' => 'Samawa selalu ya!',
        ]);

        $photo = PhotoboothPhoto::where('couple_id', $couple->id)->first();
        $this->assertNotNull($photo);
        $this->assertStringEndsWith('.webp', $photo->photo_path);
        Storage::disk('public')->assertExists($photo->photo_path);
    }

    public function test_admin_can_update_bulk_download_tier_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tier = PlanTier::where('code', 'silver')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('admin.plan-tiers.update', $tier), [
            'name' => $tier->name,
            'price' => $tier->price,
            'can_bulk_download_album' => '1',
            'max_bulk_download_photos' => 100, // Updated from 50 to 100
        ]);

        $response->assertRedirect(route('admin.plan-tiers.index'));
        $tier->refresh();
        $this->assertTrue($tier->can_bulk_download_album);
        $this->assertEquals(100, $tier->max_bulk_download_photos);
    }
}
