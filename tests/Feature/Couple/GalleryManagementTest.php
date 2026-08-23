<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\GalleryPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_gallery_page(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $photo = GalleryPhoto::factory()->create([
            'couple_id' => $couple->id,
            'disk' => 'public',
            'path' => "gallery/{$couple->id}/photo1.webp",
        ]);

        $response = $this->actingAs($user)->get(route('couple.gallery.index', $couple));

        $response->assertOk();
        $response->assertSee('Galeri Foto Pre-Wedding');
        $response->assertSee($photo->url);
    }

    public function test_couple_can_upload_multiple_photos(): void
    {
        Storage::fake('public');

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $file1 = UploadedFile::fake()->image('prewedding1.jpg', 1200, 800);
        $file2 = UploadedFile::fake()->image('prewedding2.png', 800, 1200);

        $response = $this->actingAs($user)->post(route('couple.gallery.store', $couple), [
            'photos' => [$file1, $file2],
        ]);

        $response->assertRedirect(route('couple.gallery.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('gallery_photos', 2);
        $this->assertSame(2, $couple->galleryPhotos()->count());

        $firstPhoto = $couple->galleryPhotos()->first();
        Storage::disk('public')->assertExists($firstPhoto->path);
    }

    public function test_couple_cannot_upload_non_image_files(): void
    {
        Storage::fake('public');

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $fakePdf = UploadedFile::fake()->create('document.pdf', 500, 'application/pdf');

        $response = $this->actingAs($user)->post(route('couple.gallery.store', $couple), [
            'photos' => [$fakePdf],
        ]);

        $response->assertSessionHasErrors(['photos.0']);
        $this->assertDatabaseCount('gallery_photos', 0);
    }

    public function test_couple_can_delete_their_own_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $path = "gallery/{$couple->id}/sample.webp";
        Storage::disk('public')->put($path, 'fake image content');

        $photo = GalleryPhoto::factory()->create([
            'couple_id' => $couple->id,
            'disk' => 'public',
            'path' => $path,
        ]);

        $response = $this->actingAs($user)->delete(route('couple.gallery.destroy', [$couple, $photo]));

        $response->assertRedirect(route('couple.gallery.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('gallery_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_couple_cannot_delete_other_couple_photo(): void
    {
        $user1 = User::factory()->couple()->create();
        $couple1 = Couple::factory()->create(['user_id' => $user1->id]);

        $user2 = User::factory()->couple()->create();
        $couple2 = Couple::factory()->create(['user_id' => $user2->id]);

        $photo2 = GalleryPhoto::factory()->create([
            'couple_id' => $couple2->id,
            'disk' => 'public',
            'path' => "gallery/{$couple2->id}/other.webp",
        ]);

        $response = $this->actingAs($user1)->delete(route('couple.gallery.destroy', [$couple1, $photo2]));

        $response->assertNotFound();
        $this->assertDatabaseHas('gallery_photos', ['id' => $photo2->id]);
    }
}
