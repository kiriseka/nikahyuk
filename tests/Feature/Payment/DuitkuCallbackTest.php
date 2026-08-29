<?php

namespace Tests\Feature\Payment;

use App\Models\Couple;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\PlanTierSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DuitkuCallbackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([PlanTierSeeder::class, TemplateSeeder::class]);
    }

    public function test_settlement_callback_updates_order_and_activates_couple_plan(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $order = Order::factory()->create([
            'couple_id' => $couple->id,
            'user_id' => $user->id,
            'plan_tier_code' => 'gold',
            'amount' => 149000,
            'status' => Order::STATUS_PENDING,
        ]);

        $merchantCode = 'DS34747';
        $apiKey = '409e0b6e7d924d0b928cb1c5705a3cd3';
        config([
            'services.duitku.merchant_code' => $merchantCode,
            'services.duitku.api_key' => $apiKey,
        ]);

        $signature = hash_hmac('sha256', $merchantCode.'149000'.$order->order_number, $apiKey);

        $response = $this->postJson(route('payments.duitku.callback'), [
            'merchantCode' => $merchantCode,
            'amount' => '149000',
            'merchantOrderId' => $order->order_number,
            'productDetail' => 'Upgrade Paket: Gold / VIP',
            'paymentCode' => 'SP',
            'resultCode' => '00',
            'reference' => 'D34747CX80TZJ85Q70QCI',
            'signature' => $signature,
        ]);

        $response->assertOk();
        $response->assertJson(['status' => 'success']);

        $order->refresh();
        $couple->refresh();

        $this->assertTrue($order->isPaid());
        $this->assertEquals(Order::STATUS_PAID, $order->status);
        $this->assertEquals('D34747CX80TZJ85Q70QCI', $order->reference);
        $this->assertNotNull($order->paid_at);
        $this->assertEquals('gold', $couple->plan);
    }

    public function test_failed_callback_marks_order_as_failed(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $order = Order::factory()->create([
            'couple_id' => $couple->id,
            'user_id' => $user->id,
            'plan_tier_code' => 'silver',
            'amount' => 99000,
            'status' => Order::STATUS_PENDING,
        ]);

        $merchantCode = 'DS34747';
        $apiKey = '409e0b6e7d924d0b928cb1c5705a3cd3';
        config([
            'services.duitku.merchant_code' => $merchantCode,
            'services.duitku.api_key' => $apiKey,
        ]);

        $signature = hash_hmac('sha256', $merchantCode.'99000'.$order->order_number, $apiKey);

        $response = $this->postJson(route('payments.duitku.callback'), [
            'merchantCode' => $merchantCode,
            'amount' => '99000',
            'merchantOrderId' => $order->order_number,
            'productDetail' => 'Upgrade Paket: Silver / Pro',
            'paymentCode' => 'BC',
            'resultCode' => '01', // Failed
            'signature' => $signature,
        ]);

        $response->assertOk();

        $order->refresh();
        $couple->refresh();

        $this->assertEquals(Order::STATUS_FAILED, $order->status);
        $this->assertEquals('free', $couple->plan);
    }

    public function test_callback_with_invalid_signature_returns_forbidden(): void
    {
        $order = Order::factory()->create([
            'amount' => 99000,
            'status' => Order::STATUS_PENDING,
        ]);

        config([
            'services.duitku.merchant_code' => 'DS34747',
            'services.duitku.api_key' => 'valid_api_key',
        ]);

        $response = $this->postJson(route('payments.duitku.callback'), [
            'merchantCode' => 'DS34747',
            'amount' => '99000',
            'merchantOrderId' => $order->order_number,
            'resultCode' => '00',
            'signature' => 'invalid_fake_signature',
        ]);

        $response->assertStatus(403);
        $this->assertEquals(Order::STATUS_PENDING, $order->fresh()->status);
    }
}
