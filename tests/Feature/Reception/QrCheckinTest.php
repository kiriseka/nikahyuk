<?php

namespace Tests\Feature\Reception;

use App\Models\Couple;
use App\Models\Guest;
use App\Models\PlanTier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrCheckinTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_and_bronze_tiers_cannot_access_reception_dashboard_or_scanner(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $freeCouple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
            'is_active' => true,
        ]);

        $this->assertFalse($freeCouple->canUseQrCheckin());

        // 1. Couple Dashboard Reception route redirects to dashboard with upsell modal
        $response = $this->actingAs($user)->get(route('couple.reception.index', $freeCouple));
        $response->assertRedirect(route('couple.dashboard', $freeCouple));
        $response->assertSessionHas('error');
        $response->assertSessionHas('show_upsell');

        // 2. Public scanner route aborts 403
        $scannerResponse = $this->get(route('reception.auth', $freeCouple));
        $scannerResponse->assertStatus(403);

        $checkinResponse = $this->postJson(route('reception.checkin.process', $freeCouple), [
            'qr_data' => 'dummy',
        ]);
        $checkinResponse->assertStatus(403);
    }

    public function test_silver_and_gold_tiers_can_access_reception_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
            'is_active' => true,
        ]);

        $this->assertTrue($couple->canUseQrCheckin());

        $response = $this->actingAs($user)->get(route('couple.reception.index', $couple));
        $response->assertOk();
        $response->assertSee('Buku Tamu Digital');
    }

    public function test_receptionist_can_login_with_valid_pin(): void
    {
        $couple = Couple::factory()->create([
            'plan' => 'silver',
            'is_active' => true,
            'reception_pin' => '123456',
        ]);

        // Wrong PIN fails
        $wrongResponse = $this->post(route('reception.verify-pin', $couple), [
            'pin' => '999999',
            'station_name' => 'Meja A',
        ]);
        $wrongResponse->assertSessionHasErrors('pin');

        // Correct PIN succeeds and redirects to scanner
        $validResponse = $this->post(route('reception.verify-pin', $couple), [
            'pin' => '123456',
            'station_name' => 'Meja A',
        ]);
        $validResponse->assertRedirect(route('reception.scanner', $couple));
        $validResponse->assertSessionHas('success');
    }

    public function test_scanner_successfully_checks_in_guest_via_qr_token(): void
    {
        $couple = Couple::factory()->create([
            'plan' => 'silver',
            'is_active' => true,
            'reception_pin' => '123456',
            'total_souvenirs_stocked' => 100,
        ]);

        $guest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Bpk. Hendra Gunawan',
            'category' => 'vip',
            'table_number' => 'VIP 01',
            'party_size' => 2,
            'checkin_status' => 'pending',
        ]);

        $qrPayload = $guest->qr_code_data;

        // Login as receptionist session
        $this->withSession([
            "reception_auth_{$couple->id}" => true,
            "reception_station_{$couple->id}" => 'Meja Penerima 1',
        ]);

        $response = $this->postJson(route('reception.checkin.process', $couple), [
            'qr_data' => $qrPayload,
            'actual_pax' => 2,
            'souvenir_claimed' => true,
            'physical_gift_received' => true,
            'physical_gift_note' => 'Amplop Putih',
        ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'SUCCESS',
            'guest' => [
                'name' => 'Bpk. Hendra Gunawan',
                'category' => 'vip',
                'table_number' => 'VIP 01',
                'souvenir_claimed' => true,
                'physical_gift_received' => true,
            ],
            'stats' => [
                'total_checked_in' => 1,
                'remaining_souvenirs' => 99,
            ],
        ]);

        $guest->refresh();
        $this->assertEquals('checked_in', $guest->checkin_status);
        $this->assertNotNull($guest->checked_in_at);
        $this->assertEquals('Meja Penerima 1', $guest->checked_in_by);
        $this->assertTrue($guest->souvenir_claimed);
        $this->assertTrue($guest->physical_gift_received);
    }

    public function test_scanner_detects_and_warns_on_double_checkin(): void
    {
        $couple = Couple::factory()->create([
            'plan' => 'silver',
            'is_active' => true,
            'reception_pin' => '123456',
        ]);

        $guest = Guest::factory()->checkedIn()->create([
            'couple_id' => $couple->id,
            'name' => 'Siti Aminah',
            'checked_in_by' => 'Meja Penerima 1',
        ]);

        $this->withSession([
            "reception_auth_{$couple->id}" => true,
            "reception_station_{$couple->id}" => 'Meja Penerima 2',
        ]);

        $response = $this->postJson(route('reception.checkin.process', $couple), [
            'qr_data' => $guest->qr_code_data,
        ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'ALREADY_CHECKED_IN',
        ]);
        $this->assertStringContainsString('SUDAH CHECK-IN', $response->json('message'));
    }

    public function test_manual_guest_search_endpoint(): void
    {
        $couple = Couple::factory()->create([
            'plan' => 'silver',
            'is_active' => true,
        ]);

        Guest::factory()->create([
            'couple_id' => $couple->id,
            'name' => 'Prof. Dr. Bambang Sudarmono',
        ]);

        $this->withSession([
            "reception_auth_{$couple->id}" => true,
        ]);

        $response = $this->getJson(route('reception.search', ['couple' => $couple, 'q' => 'Bambang']));
        $response->assertOk();
        $response->assertJsonCount(1, 'guests');
        $this->assertEquals('Prof. Dr. Bambang Sudarmono', $response->json('guests.0.name'));
    }

    public function test_couple_can_update_reception_settings_and_export_csv(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'gold',
            'is_active' => true,
        ]);

        Guest::factory()->count(3)->create(['couple_id' => $couple->id]);

        // 1. Update settings
        $settingsResponse = $this->actingAs($user)->put(route('couple.reception.settings.update', $couple), [
            'reception_pin' => '654321',
            'total_souvenirs_stocked' => 250,
            'enable_souvenir_tracking' => 1,
            'enable_physical_gift_tracking' => 1,
        ]);

        $settingsResponse->assertRedirect(route('couple.reception.index', $couple));
        $settingsResponse->assertSessionHas('success');

        $couple->refresh();
        $this->assertEquals('654321', $couple->reception_pin);
        $this->assertEquals(250, $couple->total_souvenirs_stocked);

        // 2. Export CSV
        $exportResponse = $this->actingAs($user)->get(route('couple.reception.export', $couple));
        $exportResponse->assertOk();
        $this->assertEquals('text/csv; charset=UTF-8', $exportResponse->headers->get('content-type'));
    }

    public function test_admin_can_toggle_qr_checkin_permission(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tier = PlanTier::factory()->create([
            'code' => 'silver',
            'name' => 'Silver / Pro',
            'price' => 99000,
            'can_qr_checkin' => true,
        ]);

        $this->actingAs($admin)->put(route('admin.plan-tiers.update', $tier), [
            'name' => $tier->name,
            'price' => $tier->price,
            'can_qr_checkin' => 0,
        ]);

        $tier->refresh();
        $this->assertFalse($tier->can_qr_checkin);
    }
}
