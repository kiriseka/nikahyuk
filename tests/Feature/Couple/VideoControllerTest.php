<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\CoupleVideo;
use App\Models\PlanTier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoControllerTest extends TestCase
{
    use RefreshDatabase;

    // ─── Helpers ────────────────────────────────────────────────────────────

    /**
     * @param  array<string, mixed>  $tierOverrides
     */
    private function coupleWithTier(array $tierOverrides = []): array
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $tier = PlanTier::where('code', $couple->plan ?? 'free')->first();
        if ($tier) {
            $tier->update($tierOverrides);
        }

        return [$user, $couple];
    }

    private function silverCouple(): array
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'silver']);

        PlanTier::firstOrCreate(['code' => 'silver'], PlanTier::defaultDefinitions()['silver']);

        return [$user, $couple];
    }

    // ─── Index ───────────────────────────────────────────────────────────────

    public function test_couple_can_view_video_page(): void
    {
        [$user, $couple] = $this->silverCouple();

        $response = $this->actingAs($user)->get(route('couple.videos.index', $couple));

        $response->assertOk();
        $response->assertSee('Video Pernikahan');
    }

    public function test_free_couple_sees_upsell_on_video_page(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);
        PlanTier::firstOrCreate(['code' => 'free'], PlanTier::defaultDefinitions()['free']);

        $response = $this->actingAs($user)->get(route('couple.videos.index', $couple));

        $response->assertOk();
        $response->assertSee('Lihat Pilihan Upgrade');
    }

    // ─── Store ───────────────────────────────────────────────────────────────

    public function test_silver_couple_can_add_youtube_video(): void
    {
        [$user, $couple] = $this->silverCouple();

        $response = $this->actingAs($user)->post(route('couple.videos.store', $couple), [
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'title' => 'Our Highlight Reel',
        ]);

        $response->assertRedirect(route('couple.videos.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('couple_videos', [
            'couple_id' => $couple->id,
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'title' => 'Our Highlight Reel',
            'platform' => 'youtube',
        ]);
    }

    public function test_silver_couple_can_add_vimeo_video(): void
    {
        [$user, $couple] = $this->silverCouple();

        $this->actingAs($user)->post(route('couple.videos.store', $couple), [
            'url' => 'https://vimeo.com/123456789',
        ]);

        $this->assertDatabaseHas('couple_videos', [
            'couple_id' => $couple->id,
            'platform' => 'vimeo',
        ]);
    }

    public function test_free_couple_cannot_add_video(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);
        PlanTier::firstOrCreate(['code' => 'free'], PlanTier::defaultDefinitions()['free']);

        $response = $this->actingAs($user)->post(route('couple.videos.store', $couple), [
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);

        $response->assertRedirect(route('couple.videos.index', $couple));
        $response->assertSessionHas('error');

        $this->assertDatabaseCount('couple_videos', 0);
    }

    public function test_invalid_url_is_rejected(): void
    {
        [$user, $couple] = $this->silverCouple();

        $response = $this->actingAs($user)->post(route('couple.videos.store', $couple), [
            'url' => 'not-a-url',
        ]);

        $response->assertSessionHasErrors(['url']);
        $this->assertDatabaseCount('couple_videos', 0);
    }

    public function test_couple_cannot_exceed_max_videos_quota(): void
    {
        [$user, $couple] = $this->silverCouple();

        // Silver tier has max_videos = 1; fill the quota
        CoupleVideo::factory()->create(['couple_id' => $couple->id]);

        $response = $this->actingAs($user)->post(route('couple.videos.store', $couple), [
            'url' => 'https://youtu.be/dQw4w9WgXcQ',
        ]);

        $response->assertRedirect(route('couple.videos.index', $couple));
        $response->assertSessionHas('error');

        $this->assertDatabaseCount('couple_videos', 1);
    }

    // ─── Update ──────────────────────────────────────────────────────────────

    public function test_couple_can_update_their_video(): void
    {
        [$user, $couple] = $this->silverCouple();
        $video = CoupleVideo::factory()->create(['couple_id' => $couple->id]);

        $response = $this->actingAs($user)->put(route('couple.videos.update', [$couple, $video]), [
            'url' => 'https://vimeo.com/987654321',
            'title' => 'Updated Title',
        ]);

        $response->assertRedirect(route('couple.videos.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('couple_videos', [
            'id' => $video->id,
            'url' => 'https://vimeo.com/987654321',
            'title' => 'Updated Title',
            'platform' => 'vimeo',
        ]);
    }

    public function test_couple_cannot_update_another_couples_video(): void
    {
        [$user, $couple] = $this->silverCouple();
        $otherCouple = Couple::factory()->create();
        $video = CoupleVideo::factory()->create(['couple_id' => $otherCouple->id]);

        $response = $this->actingAs($user)->put(route('couple.videos.update', [$couple, $video]), [
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);

        $response->assertNotFound();
    }

    // ─── Destroy ─────────────────────────────────────────────────────────────

    public function test_couple_can_delete_their_video(): void
    {
        [$user, $couple] = $this->silverCouple();
        $video = CoupleVideo::factory()->create(['couple_id' => $couple->id]);

        $response = $this->actingAs($user)->delete(route('couple.videos.destroy', [$couple, $video]));

        $response->assertRedirect(route('couple.videos.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('couple_videos', ['id' => $video->id]);
    }

    public function test_couple_cannot_delete_another_couples_video(): void
    {
        [$user, $couple] = $this->silverCouple();
        $otherCouple = Couple::factory()->create();
        $video = CoupleVideo::factory()->create(['couple_id' => $otherCouple->id]);

        $response = $this->actingAs($user)->delete(route('couple.videos.destroy', [$couple, $video]));

        $response->assertNotFound();
    }

    // ─── Reorder ─────────────────────────────────────────────────────────────

    public function test_couple_can_reorder_videos(): void
    {
        [$user, $couple] = $this->silverCouple();

        // Add 2 videos (Gold would let us, but let's use Gold tier for this test)
        $tier = PlanTier::where('code', 'silver')->first();
        if ($tier) {
            $tier->update(['max_videos' => 3]);
        }

        $v1 = CoupleVideo::factory()->create(['couple_id' => $couple->id, 'sort_order' => 1]);
        $v2 = CoupleVideo::factory()->create(['couple_id' => $couple->id, 'sort_order' => 2]);

        $response = $this->actingAs($user)->post(route('couple.videos.reorder', $couple), [
            'order' => [$v2->id, $v1->id],
        ]);

        $response->assertRedirect(route('couple.videos.index', $couple));

        $this->assertDatabaseHas('couple_videos', ['id' => $v2->id, 'sort_order' => 1]);
        $this->assertDatabaseHas('couple_videos', ['id' => $v1->id, 'sort_order' => 2]);
    }
}
