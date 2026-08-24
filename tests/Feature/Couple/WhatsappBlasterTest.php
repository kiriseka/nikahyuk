<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\Guest;
use App\Models\PlanTier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappBlasterTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_and_bronze_tiers_cannot_access_whatsapp_blaster(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'bronze',
        ]);

        $response = $this->actingAs($user)->get(route('couple.whatsapp-blaster.index', $couple));

        $response->assertRedirect(route('couple.guests.index', $couple));
        $response->assertSessionHas('error');
        $response->assertSessionHas('show_upsell');
    }

    public function test_silver_and_gold_tiers_can_access_whatsapp_blaster(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        Guest::factory()->count(3)->create([
            'couple_id' => $couple->id,
            'whatsapp_send_status' => 'unsent',
        ]);

        $response = $this->actingAs($user)->get(route('couple.whatsapp-blaster.index', $couple));

        $response->assertOk();
        $response->assertSee('WhatsApp Broadcast Blaster');
        $response->assertSee('Antrean Broadcast (Blaster)');
    }

    public function test_silver_tier_respects_batch_quota_limit(): void
    {
        // Seed default plan tiers
        foreach (PlanTier::defaultDefinitions() as $tierData) {
            PlanTier::create($tierData);
        }

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        // Create 60 guests
        Guest::factory()->count(60)->create([
            'couple_id' => $couple->id,
            'whatsapp_send_status' => 'unsent',
        ]);

        $response = $this->actingAs($user)->get(route('couple.whatsapp-blaster.index', $couple));

        $response->assertOk();
        // Silver batch limit is 50, so view receives capped queue of 50
        $response->assertViewHas('stats', function ($stats) {
            return $stats['queue_count'] === 50
                && $stats['total_matching'] === 60
                && $stats['is_capped'] === true
                && $stats['batch_limit'] === 50;
        });
    }

    public function test_gold_tier_has_unlimited_batch(): void
    {
        foreach (PlanTier::defaultDefinitions() as $tierData) {
            PlanTier::create($tierData);
        }

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'gold',
        ]);

        Guest::factory()->count(60)->create([
            'couple_id' => $couple->id,
            'whatsapp_send_status' => 'unsent',
        ]);

        $response = $this->actingAs($user)->get(route('couple.whatsapp-blaster.index', $couple));

        $response->assertOk();
        $response->assertViewHas('stats', function ($stats) {
            return $stats['queue_count'] === 60
                && $stats['total_matching'] === 60
                && $stats['is_capped'] === false
                && $stats['batch_limit'] === null;
        });
    }

    public function test_couple_can_mark_single_guest_as_sent_via_ajax(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        $guest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'whatsapp_send_status' => 'unsent',
            'whatsapp_sent_at' => null,
            'whatsapp_sent_count' => 0,
        ]);

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.mark-sent', [$couple, $guest]));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'guest_id' => $guest->id,
            'whatsapp_send_status' => 'sent',
        ]);

        $guest->refresh();
        $this->assertEquals('sent', $guest->whatsapp_send_status);
        $this->assertNotNull($guest->whatsapp_sent_at);
        $this->assertEquals(1, $guest->whatsapp_sent_count);
        $this->assertTrue($guest->isWhatsappSent());
    }

    public function test_couple_can_mark_single_guest_as_unsent_via_ajax(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        $guest = Guest::factory()->whatsappSent()->create([
            'couple_id' => $couple->id,
        ]);

        $this->assertTrue($guest->isWhatsappSent());

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.mark-unsent', [$couple, $guest]));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'guest_id' => $guest->id,
            'whatsapp_send_status' => 'unsent',
        ]);

        $guest->refresh();
        $this->assertEquals('unsent', $guest->whatsapp_send_status);
        $this->assertNull($guest->whatsapp_sent_at);
        $this->assertFalse($guest->isWhatsappSent());
    }

    public function test_couple_can_bulk_mark_guests_as_sent(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        $guests = Guest::factory()->count(3)->create([
            'couple_id' => $couple->id,
            'whatsapp_send_status' => 'unsent',
        ]);

        $guestIds = $guests->pluck('id')->toArray();

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.bulk-action', $couple), [
            'action' => 'mark_sent',
            'guest_ids' => $guestIds,
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'count' => 3,
        ]);

        foreach ($guests as $guest) {
            $this->assertEquals('sent', $guest->fresh()->whatsapp_send_status);
            $this->assertNotNull($guest->fresh()->whatsapp_sent_at);
        }
    }

    public function test_couple_can_bulk_mark_guests_as_unsent(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        $guests = Guest::factory()->count(3)->whatsappSent()->create([
            'couple_id' => $couple->id,
        ]);

        $guestIds = $guests->pluck('id')->toArray();

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.bulk-action', $couple), [
            'action' => 'mark_unsent',
            'guest_ids' => $guestIds,
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'count' => 3,
        ]);

        foreach ($guests as $guest) {
            $this->assertEquals('unsent', $guest->fresh()->whatsapp_send_status);
            $this->assertNull($guest->fresh()->whatsapp_sent_at);
        }
    }

    public function test_couple_can_bulk_delete_guests(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        $guests = Guest::factory()->count(3)->create([
            'couple_id' => $couple->id,
        ]);

        $guestIds = $guests->pluck('id')->toArray();

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.bulk-action', $couple), [
            'action' => 'delete',
            'guest_ids' => $guestIds,
        ]);

        $response->assertOk();
        $this->assertEquals(0, $couple->guests()->count());
    }

    public function test_couple_cannot_mark_other_couples_guest(): void
    {
        $user1 = User::factory()->couple()->create();
        $couple1 = Couple::factory()->create(['user_id' => $user1->id, 'plan' => 'silver']);

        $user2 = User::factory()->couple()->create();
        $couple2 = Couple::factory()->create(['user_id' => $user2->id, 'plan' => 'silver']);

        $otherGuest = Guest::factory()->create([
            'couple_id' => $couple2->id,
            'whatsapp_send_status' => 'unsent',
        ]);

        $response = $this->actingAs($user1)->postJson(route('couple.whatsapp-blaster.mark-sent', [$couple1, $otherGuest]));

        $response->assertNotFound();
    }
}
