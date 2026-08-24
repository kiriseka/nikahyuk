<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WahaBlasterTest extends TestCase
{
    use RefreshDatabase;

    public function test_waha_endpoints_require_silver_or_gold_tier(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'bronze',
        ]);

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.waha.start', $couple));
        $response->assertForbidden();

        $statusResponse = $this->actingAs($user)->getJson(route('couple.whatsapp-blaster.waha.status', $couple));
        $statusResponse->assertForbidden();
    }

    public function test_silver_couple_can_start_waha_session(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        Http::fake([
            '*/api/sessions/start' => Http::response(['name' => $couple->waha_session_name, 'status' => 'SCAN_QR_CODE'], 200),
            '*/api/sessions/'.$couple->waha_session_name => Http::response(['name' => $couple->waha_session_name, 'status' => 'SCAN_QR_CODE'], 200),
            '*/api/'.$couple->waha_session_name.'/auth/qr' => Http::response(['qr' => 'data:image/png;base64,mockqr'], 200),
        ]);

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.waha.start', $couple));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'session_name' => $couple->waha_session_name,
            'status' => 'SCAN_QR_CODE',
            'qr' => 'data:image/png;base64,mockqr',
        ]);
    }

    public function test_couple_can_check_waha_session_status(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        Http::fake([
            '*/api/sessions/'.$couple->waha_session_name => Http::response([
                'name' => $couple->waha_session_name,
                'status' => 'WORKING',
                'me' => [
                    'id' => '628123456789@c.us',
                    'pushName' => 'Ali',
                ],
            ], 200),
        ]);

        $response = $this->actingAs($user)->getJson(route('couple.whatsapp-blaster.waha.status', $couple));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'session_name' => $couple->waha_session_name,
            'status' => 'WORKING',
            'me' => [
                'id' => '628123456789@c.us',
                'pushName' => 'Ali',
            ],
        ]);
    }

    public function test_couple_can_logout_waha_session(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        Http::fake([
            '*/api/sessions/'.$couple->waha_session_name.'/logout' => Http::response(['success' => true], 200),
        ]);

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.waha.logout', $couple));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'status' => 'STOPPED',
        ]);
    }

    public function test_couple_can_send_single_guest_message_via_waha(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'gold',
        ]);

        $guest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'phone' => '081234567890',
            'whatsapp_send_status' => 'unsent',
            'whatsapp_sent_at' => null,
        ]);

        Http::fake([
            '*/api/sendText' => Http::response([
                'id' => 'msg_waha_123456',
                'status' => 'PENDING',
            ], 200),
        ]);

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.waha.send', [$couple, $guest]));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'guest_id' => $guest->id,
            'message_id' => 'msg_waha_123456',
            'whatsapp_send_status' => 'sent',
        ]);

        $guest->refresh();
        $this->assertEquals('sent', $guest->whatsapp_send_status);
        $this->assertNotNull($guest->whatsapp_sent_at);
        $this->assertEquals(1, $guest->whatsapp_sent_count);
    }

    public function test_waha_send_rejects_guest_without_phone(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        $guest = Guest::factory()->create([
            'couple_id' => $couple->id,
            'phone' => null,
            'whatsapp_send_status' => 'unsent',
        ]);

        $response = $this->actingAs($user)->postJson(route('couple.whatsapp-blaster.waha.send', [$couple, $guest]));

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'guest_id' => $guest->id,
        ]);
    }
}
