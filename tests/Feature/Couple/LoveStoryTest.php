<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\LoveStory;
use App\Models\PlanTier;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LoveStoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_can_view_love_story_management_page(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('couple.love-story.index', $couple));
        $response->assertOk();
        $response->assertSee('Kisah Cinta &amp; Timeline', false);
        $response->assertSee('Tambah Babak Cerita');
    }

    public function test_couple_can_create_love_story_milestone_with_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $photo = UploadedFile::fake()->image('first_meet.jpg', 800, 600);

        $response = $this->actingAs($user)->post(route('couple.love-story.store', $couple), [
            'title' => 'Pertama Kali Bertemu di Perpustakaan',
            'date_label' => 'Oktober 2020',
            'story' => 'Kami tidak sengaja mengambil buku yang sama di rak arsitektur.',
            'photo' => $photo,
        ]);

        $response->assertRedirect(route('couple.love-story.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('love_stories', [
            'couple_id' => $couple->id,
            'title' => 'Pertama Kali Bertemu di Perpustakaan',
            'date_label' => 'Oktober 2020',
        ]);

        $story = $couple->loveStories()->first();
        $this->assertNotNull($story->photo_path);
        Storage::disk('public')->assertExists($story->photo_path);
    }

    public function test_free_tier_cannot_exceed_max_love_stories_limit(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $freeCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
            'is_active' => true,
        ]);

        // 1st story allowed (limit is 1 for Free)
        LoveStory::factory()->create([
            'couple_id' => $freeCouple->id,
            'title' => 'Momen 1',
        ]);

        $this->assertFalse($freeCouple->canAddLoveStory(1));

        // 2nd story attempt should be blocked and trigger upsell
        $response = $this->actingAs($user)->post(route('couple.love-story.store', $freeCouple), [
            'title' => 'Momen 2 (Melebihi Kuota)',
            'story' => 'Cerita ini seharusnya ditolak oleh sistem monetisasi.',
        ]);

        $response->assertRedirect(route('couple.love-story.index', $freeCouple));
        $response->assertSessionHas('error');
        $response->assertSessionHas('show_upsell');

        $this->assertEquals(1, $freeCouple->loveStories()->count());
    }

    public function test_gold_vip_tier_can_add_unlimited_love_stories(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $goldCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'gold',
            'is_active' => true,
        ]);

        $this->assertNull($goldCouple->love_stories_limit);
        $this->assertTrue($goldCouple->canAddLoveStory(10));

        LoveStory::factory()->count(10)->create([
            'couple_id' => $goldCouple->id,
        ]);

        $this->assertEquals(10, $goldCouple->loveStories()->count());
    }

    public function test_couple_can_update_and_delete_love_story(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $story = LoveStory::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Judul Lama',
            'story' => 'Cerita Lama',
            'photo_path' => 'love_stories/old_photo.jpg',
        ]);

        Storage::disk('public')->put('love_stories/old_photo.jpg', 'fake-image-content');

        // 1. Update title and remove photo
        $updateResponse = $this->actingAs($user)->put(route('couple.love-story.update', [$couple, $story]), [
            'title' => 'Judul Baru yang Romantis',
            'story' => 'Cerita Baru yang Mengharukan',
            'remove_photo' => 1,
        ]);

        $updateResponse->assertRedirect(route('couple.love-story.index', $couple));
        $story->refresh();
        $this->assertEquals('Judul Baru yang Romantis', $story->title);
        $this->assertNull($story->photo_path);
        Storage::disk('public')->assertMissing('love_stories/old_photo.jpg');

        // 2. Delete story
        $deleteResponse = $this->actingAs($user)->delete(route('couple.love-story.destroy', [$couple, $story]));
        $deleteResponse->assertRedirect(route('couple.love-story.index', $couple));
        $this->assertDatabaseMissing('love_stories', ['id' => $story->id]);
    }

    public function test_couple_can_reorder_love_stories(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $s1 = LoveStory::factory()->create(['couple_id' => $couple->id, 'order' => 1]);
        $s2 = LoveStory::factory()->create(['couple_id' => $couple->id, 'order' => 2]);

        $response = $this->actingAs($user)->post(route('couple.love-story.reorder', $couple), [
            'story_ids' => [$s2->id, $s1->id],
        ]);

        $response->assertRedirect(route('couple.love-story.index', $couple));

        $s1->refresh();
        $s2->refresh();

        $this->assertEquals(2, $s1->order);
        $this->assertEquals(1, $s2->order);
    }

    public function test_admin_can_update_max_love_stories_for_plan_tier(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tier = PlanTier::factory()->create([
            'code' => 'bronze',
            'name' => 'Bronze / Hemat',
            'price' => 25000,
            'max_love_stories' => 3,
        ]);

        $this->actingAs($admin)->put(route('admin.plan-tiers.update', $tier), [
            'name' => $tier->name,
            'price' => $tier->price,
            'max_love_stories' => 5,
        ]);

        $tier->refresh();
        $this->assertEquals(5, $tier->max_love_stories);
    }

    public function test_public_invitation_renders_love_story_timeline(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $couple = Couple::factory()->create([
            'template_id' => $template->id,
            'slug' => 'romeo-dan-juliet',
            'is_active' => true,
        ]);

        LoveStory::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Pertemuan Pertama di Verona',
            'date_label' => 'Tahun 2021',
            'story' => 'Sebuah tatapan pertama yang tak terlupakan di pesta dansa.',
            'order' => 1,
        ]);

        $response = $this->get(route('invite.show', $couple));
        $response->assertOk();
        $response->assertSee('Pertemuan Pertama di Verona');
        $response->assertSee('Tahun 2021');
        $response->assertSee('Sebuah tatapan pertama yang tak terlupakan di pesta dansa.');
    }

    public function test_couple_can_update_narrative_story(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'story_mode' => 'timeline',
            'story' => null,
        ]);

        $response = $this->actingAs($user)->put(route('couple.love-story.narrative.update', $couple), [
            'story' => 'Ini adalah kisah cinta narasi satu paragraf yang manis.',
        ]);

        $response->assertRedirect(route('couple.love-story.index', $couple));
        $response->assertSessionHas('success');

        $couple->refresh();
        $this->assertSame('Ini adalah kisah cinta narasi satu paragraf yang manis.', $couple->story);
        $this->assertSame('narrative', $couple->story_mode);
        $this->assertTrue($couple->isNarrativeStory());
    }

    public function test_couple_can_switch_story_mode(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'story_mode' => 'timeline',
        ]);

        $response = $this->actingAs($user)->post(route('couple.love-story.switch-mode', $couple), [
            'story_mode' => 'narrative',
        ]);

        $response->assertRedirect(route('couple.love-story.index', $couple));
        $couple->refresh();
        $this->assertSame('narrative', $couple->story_mode);

        $this->actingAs($user)->post(route('couple.love-story.switch-mode', $couple), [
            'story_mode' => 'timeline',
        ]);
        $couple->refresh();
        $this->assertSame('timeline', $couple->story_mode);
    }

    public function test_public_invitation_renders_narrative_when_narrative_mode_is_active(): void
    {
        $template = Template::factory()->create(['slug' => 'elegant']);
        $couple = Couple::factory()->create([
            'template_id' => $template->id,
            'slug' => 'adam-dan-hawa',
            'story_mode' => 'narrative',
            'story' => 'Kisah cinta abadi dua insan manusia di taman surga.',
            'is_active' => true,
        ]);

        // Even if timeline chapters exist, narrative mode displays the single paragraph
        LoveStory::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Timeline Chapter yang Tidak Dipilih',
            'story' => 'Chapter tersembunyi',
        ]);

        $response = $this->get(route('invite.show', $couple));
        $response->assertOk();
        $response->assertSee('Kisah cinta abadi dua insan manusia di taman surga.');
        $response->assertDontSee('Timeline Chapter yang Tidak Dipilih');
    }
}
