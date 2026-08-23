<?php

namespace Tests\Feature\Admin;

use App\Models\MusicTrack;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MusicTrackManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_music_library_list_with_search_and_category_filter(): void
    {
        $admin = User::factory()->admin()->create();

        MusicTrack::factory()->create([
            'title' => 'Janji Suci Akustik',
            'artist' => 'Yovie',
            'category' => 'Pop Romantis',
        ]);

        MusicTrack::factory()->create([
            'title' => 'Kecapi Suling Sunda',
            'artist' => 'Mang Koko',
            'category' => 'Tradisional Sunda',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.music-tracks.index', ['search' => 'Suling']));

        $response->assertOk();
        $response->assertSee('Kecapi Suling Sunda');
        $response->assertDontSee('Janji Suci Akustik');
    }

    public function test_admin_can_upload_new_music_track_to_library(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $audioFile = UploadedFile::fake()->create('romantic_song.mp3', 3000, 'audio/mpeg');

        $response = $this->actingAs($admin)->post(route('admin.music-tracks.store'), [
            'title' => 'Pernikahan Impian',
            'artist' => 'Anandito Dwis',
            'category' => 'Islami / Nasyid',
            'music_file' => $audioFile,
            'sort_order' => 1,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.music-tracks.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('music_tracks', [
            'title' => 'Pernikahan Impian',
            'artist' => 'Anandito Dwis',
            'category' => 'Islami / Nasyid',
            'is_active' => 1,
        ]);

        $track = MusicTrack::where('title', 'Pernikahan Impian')->first();
        Storage::disk('public')->assertExists($track->file_path);
    }

    public function test_admin_can_update_music_track_details_and_replace_audio_file(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $oldPath = 'music-library/old_track.mp3';
        Storage::disk('public')->put($oldPath, 'old-audio-data');

        $track = MusicTrack::factory()->create([
            'title' => 'Judul Lama',
            'file_path' => $oldPath,
        ]);

        $newAudioFile = UploadedFile::fake()->create('new_track.mp3', 2500, 'audio/mpeg');

        $response = $this->actingAs($admin)->put(route('admin.music-tracks.update', $track), [
            'title' => 'Judul Baru Diperbarui',
            'artist' => 'Artis Baru',
            'category' => 'Klasik Piano',
            'music_file' => $newAudioFile,
            'sort_order' => 5,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.music-tracks.index'));

        $track->refresh();
        $this->assertSame('Judul Baru Diperbarui', $track->title);
        $this->assertSame('Artis Baru', $track->artist);
        $this->assertSame('Klasik Piano', $track->category);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($track->file_path);
    }

    public function test_admin_can_toggle_track_active_status(): void
    {
        $admin = User::factory()->admin()->create();
        $track = MusicTrack::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.music-tracks.toggle-active', $track));

        $response->assertRedirect();
        $track->refresh();
        $this->assertFalse($track->is_active);
    }

    public function test_admin_can_delete_music_track(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $path = 'music-library/track_to_delete.mp3';
        Storage::disk('public')->put($path, 'audio-data');

        $track = MusicTrack::factory()->create(['file_path' => $path]);

        $response = $this->actingAs($admin)->delete(route('admin.music-tracks.destroy', $track));

        $response->assertRedirect(route('admin.music-tracks.index'));
        $this->assertDatabaseMissing('music_tracks', ['id' => $track->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
