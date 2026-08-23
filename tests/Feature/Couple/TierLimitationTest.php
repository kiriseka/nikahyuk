<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\Event;
use App\Models\GiftAccount;
use App\Models\Guest;
use App\Models\Template;
use App\Models\User;
use Database\Seeders\PlanTierSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TierLimitationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([PlanTierSeeder::class, TemplateSeeder::class]);
    }

    public function test_free_tier_limits_guests_to_max_allowed(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        // Free tier has 20 max guests. Create 20 guests.
        Guest::factory()->count(20)->create(['couple_id' => $couple->id]);

        $this->assertEquals(20, $couple->guests()->count());
        $this->assertFalse($couple->canAddGuest(1));

        // Attempting to add 21st guest via store endpoint should redirect with error
        $response = $this->actingAs($user)
            ->post(route('couple.guests.store', $couple), [
                'name' => 'Tamu Ke-21',
                'party_size' => 1,
                'rsvp_status' => 'pending',
            ]);

        $response->assertRedirect(route('couple.guests.index', $couple));
        $response->assertSessionHas('error');
        $this->assertEquals(20, $couple->guests()->count());
    }

    public function test_free_tier_limits_events_to_max_allowed(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        // Free tier max events is 2. Create 2 events.
        Event::factory()->count(2)->create(['couple_id' => $couple->id]);

        $this->assertFalse($couple->canAddEvent());

        // Attempting to add 3rd event should fail
        $response = $this->actingAs($user)
            ->post(route('couple.events.store', $couple), [
                'title' => 'Resepsi Sesi 2',
                'start_time' => now()->addDays(10)->format('Y-m-d H:i'),
            ]);

        $response->assertRedirect(route('couple.events.index', $couple));
        $response->assertSessionHas('error');
        $this->assertEquals(2, $couple->events()->count());
    }

    public function test_free_tier_limits_gift_accounts_to_max_allowed(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        // Free tier max gift accounts is 1. Create 1 account.
        GiftAccount::factory()->create(['couple_id' => $couple->id]);

        $this->assertFalse($couple->canAddGiftAccount());

        $response = $this->actingAs($user)
            ->post(route('couple.gift-accounts.store', $couple), [
                'type' => 'bank_transfer',
                'bank_name' => 'Bank Mandiri',
                'account_number' => '1234567890',
                'account_name' => 'John Doe',
            ]);

        $response->assertRedirect(route('couple.gift-accounts.index', $couple));
        $response->assertSessionHas('error');
        $this->assertEquals(1, $couple->giftAccounts()->count());
    }

    public function test_couple_can_upgrade_to_bronze_and_get_higher_limits(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $response = $this->actingAs($user)
            ->post(route('couple.upgrade.process', $couple), [
                'plan' => 'bronze',
            ]);

        $response->assertRedirect(route('couple.upgrade.show', $couple));
        $response->assertSessionHas('success');

        $couple->refresh();
        $this->assertEquals('bronze', $couple->plan);
        $this->assertEquals(100, $couple->guests_limit);
        $this->assertTrue($couple->canUseCalendarSync());
    }

    public function test_couple_can_upgrade_to_silver_and_gold(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        // Upgrade to Silver
        $this->actingAs($user)
            ->post(route('couple.upgrade.process', $couple), [
                'plan' => 'silver',
            ]);

        $couple->refresh();
        $this->assertEquals('silver', $couple->plan);
        $this->assertEquals(350, $couple->guests_limit);
        $this->assertTrue($couple->canUseCustomMusic());
        $this->assertTrue($couple->canUseSegmentation());

        // Upgrade to Gold
        $this->actingAs($user)
            ->post(route('couple.upgrade.process', $couple), [
                'plan' => 'gold',
            ]);

        $couple->refresh();
        $this->assertEquals('gold', $couple->plan);
        $this->assertNull($couple->guests_limit); // Unlimited
        $this->assertTrue($couple->canRemoveWatermark());
    }

    public function test_watermark_policy_only_gold_can_remove_watermark(): void
    {
        $coupleFree = Couple::factory()->create(['plan' => 'free', 'show_watermark' => false]);
        $coupleBronze = Couple::factory()->create(['plan' => 'bronze', 'show_watermark' => false]);
        $coupleSilver = Couple::factory()->create(['plan' => 'silver', 'show_watermark' => false]);
        $coupleGold = Couple::factory()->create(['plan' => 'gold', 'show_watermark' => false]);

        // Free, Bronze, and Silver MUST always show watermark even if show_watermark column is false
        $this->assertTrue($coupleFree->shouldShowWatermark());
        $this->assertFalse($coupleFree->canRemoveWatermark());

        $this->assertTrue($coupleBronze->shouldShowWatermark());
        $this->assertFalse($coupleBronze->canRemoveWatermark());

        $this->assertTrue($coupleSilver->shouldShowWatermark());
        $this->assertFalse($coupleSilver->canRemoveWatermark());

        // Only Gold can remove watermark
        $this->assertTrue($coupleGold->canRemoveWatermark());
        $this->assertFalse($coupleGold->shouldShowWatermark());
    }

    public function test_couple_cannot_select_template_above_their_tier(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $goldTemplate = Template::where('tier', 'gold')->firstOrFail();

        $this->assertFalse($couple->canUseTemplate($goldTemplate));

        $response = $this->actingAs($user)
            ->put(route('couple.theme.update', $couple), [
                'template_id' => $goldTemplate->id,
            ]);

        $response->assertRedirect(route('couple.theme.edit', $couple));
        $response->assertSessionHas('error');
        $this->assertNotEquals($goldTemplate->id, $couple->fresh()->template_id);
    }

    public function test_couple_can_select_template_when_upgraded_to_required_tier(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'gold',
        ]);

        $goldTemplate = Template::where('tier', 'gold')->firstOrFail();

        $this->assertTrue($couple->canUseTemplate($goldTemplate));

        $response = $this->actingAs($user)
            ->put(route('couple.theme.update', $couple), [
                'template_id' => $goldTemplate->id,
            ]);

        $response->assertRedirect(route('couple.theme.edit', $couple));
        $response->assertSessionHas('success');
        $this->assertEquals($goldTemplate->id, $couple->fresh()->template_id);
    }

    public function test_accessing_create_routes_when_limits_reached_flashes_upsell_modal_data(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        // Max out guests (20), events (2), gift accounts (1)
        Guest::factory()->count(20)->create(['couple_id' => $couple->id]);
        Event::factory()->count(2)->create(['couple_id' => $couple->id]);
        GiftAccount::factory()->create(['couple_id' => $couple->id]);

        // 1. Guest Create route
        $guestResponse = $this->actingAs($user)->get(route('couple.guests.create', $couple));
        $guestResponse->assertRedirect(route('couple.guests.index', $couple));
        $guestResponse->assertSessionHas('show_upsell');
        $guestResponse->assertSessionHas('error');

        // 2. Guest Import route
        $importResponse = $this->actingAs($user)->get(route('couple.guests.import', $couple));
        $importResponse->assertRedirect(route('couple.guests.index', $couple));
        $importResponse->assertSessionHas('show_upsell');

        // 3. Event Create route
        $eventResponse = $this->actingAs($user)->get(route('couple.events.create', $couple));
        $eventResponse->assertRedirect(route('couple.events.index', $couple));
        $eventResponse->assertSessionHas('show_upsell');

        // 4. Gift Account Create route
        $giftResponse = $this->actingAs($user)->get(route('couple.gift-accounts.create', $couple));
        $giftResponse->assertRedirect(route('couple.gift-accounts.index', $couple));
        $giftResponse->assertSessionHas('show_upsell');
    }

    public function test_free_and_bronze_tiers_cannot_submit_guest_segmentation_or_table_numbers(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $this->assertFalse($couple->canUseSegmentation());

        // Attempting to set VIP category on Free tier should fail with validation error & upsell
        $response = $this->actingAs($user)
            ->post(route('couple.guests.store', $couple), [
                'name' => 'Tamu VIP Coba Bypass',
                'party_size' => 1,
                'rsvp_status' => 'pending',
                'category' => 'vip',
            ]);

        $response->assertSessionHasErrors('category');
        $response->assertSessionHas('show_upsell');

        // Attempting to set table number on Free tier should fail with validation error & upsell
        $responseTable = $this->actingAs($user)
            ->post(route('couple.guests.store', $couple), [
                'name' => 'Tamu Meja Coba Bypass',
                'party_size' => 1,
                'rsvp_status' => 'pending',
                'category' => 'regular',
                'table_number' => 'Meja 01',
            ]);

        $responseTable->assertSessionHasErrors('category');
        $responseTable->assertSessionHas('show_upsell');
    }

    public function test_silver_and_gold_tiers_can_submit_guest_segmentation_and_table_numbers(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        $this->assertTrue($couple->canUseSegmentation());

        $response = $this->actingAs($user)
            ->post(route('couple.guests.store', $couple), [
                'name' => 'Keluarga Besar Budi',
                'party_size' => 2,
                'rsvp_status' => 'pending',
                'category' => 'family',
                'table_number' => 'Meja Utama A',
            ]);

        $response->assertRedirect(route('couple.guests.index', $couple));
        $response->assertSessionHas('success');

        $guest = $couple->guests()->first();
        $this->assertEquals('family', $guest->category);
        $this->assertEquals('Meja Utama A', $guest->table_number);
    }

    public function test_free_and_bronze_tiers_cannot_upload_custom_mp3_music(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $this->assertFalse($couple->canUseCustomMusic());

        $file = UploadedFile::fake()->create('custom_wedding_song.mp3', 2048, 'audio/mpeg');

        $response = $this->actingAs($user)
            ->put(route('couple.invitation-settings.update', $couple), [
                'bride_name' => 'Siti',
                'groom_name' => 'Budi',
                'music_file' => $file,
            ]);

        $response->assertSessionHasErrors('music_file');
        $response->assertSessionHas('show_upsell');
        $this->assertNull($couple->fresh()->music_file);
    }

    public function test_free_tier_cannot_download_event_ics_calendar(): void
    {
        $couple = Couple::factory()->create(['plan' => 'free']);
        $event = Event::factory()->create(['couple_id' => $couple->id]);

        $this->assertFalse($couple->canUseCalendarSync());

        $response = $this->get(route('calendar.event', ['couple' => $couple, 'event' => $event]));
        $response->assertStatus(403);
    }

    public function test_bronze_and_above_can_download_event_ics_calendar(): void
    {
        $couple = Couple::factory()->create(['plan' => 'bronze']);
        $event = Event::factory()->create(['couple_id' => $couple->id]);

        $this->assertTrue($couple->canUseCalendarSync());

        $response = $this->get(route('calendar.event', ['couple' => $couple, 'event' => $event]));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/calendar; charset=utf-8');
    }

    public function test_free_and_bronze_tiers_cannot_save_custom_whatsapp_template(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'bronze',
        ]);

        $this->assertFalse($couple->canUseWhatsappBlaster());

        $response = $this->actingAs($user)
            ->put(route('couple.whatsapp.update', $couple), [
                'whatsapp_template' => 'Custom text message {link}',
            ]);

        $response->assertRedirect(route('couple.whatsapp.edit', $couple));
        $response->assertSessionHas('error');
        $response->assertSessionHas('show_upsell');
        $this->assertNull($couple->fresh()->whatsapp_template);
    }
}
