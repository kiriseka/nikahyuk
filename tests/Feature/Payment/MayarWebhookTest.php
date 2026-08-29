<?php

namespace Tests\Feature\Payment;

use App\Models\Couple;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\PlanTierSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MayarWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([PlanTierSeeder::class, TemplateSeeder::class]);
    }

    public function test_payment_received_webhook_updates_order_and_activates_couple_plan(): void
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

        $response = $this->postJson(route('payments.mayar.webhook'), [
            'event' => 'payment.received',
            'data' => [
                'id' => 'myr-trans-123456',
                'status' => true,
                'amount' => 149000,
                'customerName' => 'Pengantin & Pasangan',
                'customerEmail' => $user->email,
                'extraData' => [
                    'order_number' => $order->order_number,
                    'order_id' => $order->id,
                    'couple_id' => $couple->id,
                    'plan_tier_code' => 'gold',
                ],
            ],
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

    public function test_invoice_paid_webhook_activates_silver_plan(): void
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

        $response = $this->postJson(route('payments.mayar.webhook'), [
            'event' => 'invoice.paid',
            'data' => [
                'id' => 'myr-inv-998877',
                'status' => 'PAID',
                'amount' => 99000,
                'description' => "Upgrade Paket TemanHidup: Silver (#{$order->order_number})",
            ],
        ]);

        $response->assertOk();
        $response->assertJson(['status' => 'success']);

        $order->refresh();
        $couple->refresh();

        $this->assertTrue($order->isPaid());
        $this->assertEquals(Order::STATUS_PAID, $order->status);
        $this->assertEquals('silver', $couple->plan);
    }

    public function test_payment_failed_webhook_marks_order_as_failed(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $order = Order::factory()->create([
            'couple_id' => $couple->id,
            'user_id' => $user->id,
            'plan_tier_code' => 'bronze',
            'amount' => 49000,
            'status' => Order::STATUS_PENDING,
        ]);

        $response = $this->postJson(route('payments.mayar.webhook'), [
            'event' => 'payment.failed',
            'data' => [
                'id' => 'myr-fail-112233',
                'status' => 'FAILED',
                'extraData' => [
                    'order_number' => $order->order_number,
                ],
            ],
        ]);

        $response->assertOk();

        $order->refresh();
        $couple->refresh();

        $this->assertEquals(Order::STATUS_FAILED, $order->status);
        $this->assertEquals('free', $couple->plan);
    }

    public function test_payment_expired_webhook_marks_order_as_expired(): void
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

        $response = $this->postJson(route('payments.mayar.webhook'), [
            'event' => 'payment.expired',
            'data' => [
                'id' => 'myr-exp-445566',
                'status' => 'EXPIRED',
                'extraData' => [
                    'order_number' => $order->order_number,
                ],
            ],
        ]);

        $response->assertOk();

        $order->refresh();
        $couple->refresh();

        $this->assertEquals(Order::STATUS_EXPIRED, $order->status);
        $this->assertEquals('free', $couple->plan);
    }

    public function test_payment_received_with_order_id_in_extra_data(): void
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

        $response = $this->postJson(route('payments.mayar.webhook'), [
            'event' => 'payment.received',
            'data' => [
                'id' => 'myr-trans-v2-test',
                'status' => true,
                'amount' => 149000,
                'extraData' => [
                    'orderId' => (string) $order->id,
                    'order_number' => $order->order_number,
                ],
            ],
        ]);

        $response->assertOk();
        $response->assertJson(['status' => 'success']);

        $order->refresh();
        $couple->refresh();

        $this->assertTrue($order->isPaid());
        $this->assertEquals('gold', $couple->plan);
    }

    public function test_webhook_idempotency_does_not_double_process(): void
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

        $payload = [
            'event' => 'payment.received',
            'data' => [
                'id' => 'myr-trans-idempotent-test',
                'status' => true,
                'amount' => 99000,
                'extraData' => [
                    'orderId' => (string) $order->id,
                    'order_number' => $order->order_number,
                ],
            ],
        ];

        // First delivery
        $res1 = $this->postJson(route('payments.mayar.webhook'), $payload);
        $res1->assertOk();

        $order->refresh();
        $this->assertTrue($order->isPaid());
        $initialPaidAt = $order->paid_at;

        // Duplicate delivery
        $res2 = $this->postJson(route('payments.mayar.webhook'), $payload);
        $res2->assertOk();

        $order->refresh();
        $this->assertEquals($initialPaidAt, $order->paid_at);
        $this->assertEquals(Order::STATUS_PAID, $order->status);
    }
}
