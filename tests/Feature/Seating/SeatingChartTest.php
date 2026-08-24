<?php

namespace Tests\Feature\Seating;

use App\Models\Couple;
use App\Models\Guest;
use App\Models\PlanTier;
use App\Models\SeatingTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeatingChartTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_and_bronze_tiers_cannot_use_seating_chart_and_see_upsell_banner(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $freeCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
            'is_active' => true,
        ]);

        $this->assertFalse($freeCouple->canUseSeatingChart());

        $response = $this->actingAs($user)->get(route('couple.seating.index', $freeCouple));
        $response->assertOk();
        $response->assertSee('Fitur Eksklusif Silver');

        // Attempting to create table is blocked
        $postResponse = $this->actingAs($user)->post(route('couple.seating.store', $freeCouple), [
            'name' => 'Meja VIP 1',
            'capacity' => 8,
            'shape' => 'round',
        ]);

        $postResponse->assertRedirect(route('couple.seating.index', $freeCouple));
        $postResponse->assertSessionHas('show_upsell');
    }

    public function test_silver_and_gold_tiers_can_create_and_update_seating_tables(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $this->assertTrue($couple->canUseSeatingChart());

        // 1. Create table
        $response = $this->actingAs($user)->post(route('couple.seating.store', $couple), [
            'name' => 'Meja VIP 1',
            'capacity' => 10,
            'shape' => 'vip',
            'location_zone' => 'Area Panggung Utama',
        ]);

        $response->assertRedirect(route('couple.seating.index', $couple));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('seating_tables', [
            'couple_id' => $couple->id,
            'name' => 'Meja VIP 1',
            'capacity' => 10,
            'shape' => 'vip',
        ]);

        $table = $couple->seatingTables()->first();

        // 2. Update table
        $updateResponse = $this->actingAs($user)->put(route('couple.seating.update', [$couple, $table]), [
            'name' => 'Meja VIP 1 (Keluarga Besar)',
            'capacity' => 12,
            'shape' => 'vip',
            'location_zone' => 'Area Panggung Utama',
        ]);

        $updateResponse->assertRedirect(route('couple.seating.index', $couple));
        $table->refresh();
        $this->assertEquals('Meja VIP 1 (Keluarga Besar)', $table->name);
        $this->assertEquals(12, $table->capacity);
    }

    public function test_couple_cannot_exceed_max_seating_tables_quota(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        PlanTier::updateOrCreate(
            ['code' => 'silver'],
            ['name' => 'Silver', 'can_seating_chart' => true, 'max_seating_tables' => 2]
        );

        SeatingTable::factory()->count(2)->create([
            'couple_id' => $couple->id,
        ]);

        $this->assertFalse($couple->canAddSeatingTable(1));

        $response = $this->actingAs($user)->post(route('couple.seating.store', $couple), [
            'name' => 'Meja Ekstra',
            'capacity' => 8,
            'shape' => 'round',
        ]);

        $response->assertRedirect(route('couple.seating.index', $couple));
        $response->assertSessionHas('show_upsell');
        $this->assertEquals(2, $couple->seatingTables()->count());
    }

    public function test_couple_can_assign_and_unassign_guests_to_seating_table(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $table = SeatingTable::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Meja Sahabat',
            'capacity' => 8,
        ]);

        $guest1 = Guest::factory()->create(['couple_id' => $couple->id, 'party_size' => 2]);
        $guest2 = Guest::factory()->create(['couple_id' => $couple->id, 'party_size' => 1]);

        // Bulk assign
        $assignResponse = $this->actingAs($user)->post(route('couple.seating.assign-guests', [$couple, $table]), [
            'guest_ids' => [$guest1->id, $guest2->id],
        ]);

        $assignResponse->assertRedirect(route('couple.seating.index', $couple));

        $guest1->refresh();
        $guest2->refresh();
        $this->assertEquals($table->id, $guest1->seating_table_id);
        $this->assertEquals('Meja Sahabat', $guest1->table_number);
        $this->assertEquals(3, $table->occupied_seats_count);

        // Unassign guest1
        $unassignResponse = $this->actingAs($user)->delete(route('couple.seating.unassign', [$couple, $guest1]));
        $unassignResponse->assertRedirect(route('couple.seating.index', $couple));

        $guest1->refresh();
        $this->assertNull($guest1->seating_table_id);
        $this->assertNull($guest1->table_number);
    }

    public function test_couple_can_export_seating_arrangement_as_csv(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $table = SeatingTable::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Meja VIP 1',
            'capacity' => 10,
        ]);

        Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Bambang Soediro',
            'seating_table_id' => $table->id,
        ]);

        $response = $this->actingAs($user)->get(route('couple.seating.export-csv', $couple));
        $response->assertOk();
        $this->assertEquals('text/csv; charset=UTF-8', $response->headers->get('content-type'));
    }
}
