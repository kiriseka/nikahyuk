<?php

namespace Tests\Feature\Payment;

use App\Models\Couple;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\PlanTierSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([PlanTierSeeder::class, TemplateSeeder::class]);
    }

    public function test_settlement_webhook_updates_order_and_activates_couple_plan(): void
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

        $response = $this->postJson(route('payments.midtrans.notification'), [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '149000.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'midtrans-trx-123456',
        ]);

        $response->assertOk();
        $response->assertJson(['status' => 'success']);

        $order->refresh();
        $couple->refresh();

        $this->assertTrue($order->isPaid());
        $this->assertEquals(Order::STATUS_PAID, $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertEquals('gold', $couple->plan);
    }

    public function test_expire_webhook_marks_order_as_expired(): void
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

        $response = $this->postJson(route('payments.midtrans.notification'), [
            'order_id' => $order->order_number,
            'status_code' => '202',
            'gross_amount' => '99000.00',
            'transaction_status' => 'expire',
            'payment_type' => 'bank_transfer',
        ]);

        $response->assertOk();

        $order->refresh();
        $couple->refresh();

        $this->assertEquals(Order::STATUS_EXPIRED, $order->status);
        $this->assertEquals('free', $couple->plan);
    }
}
