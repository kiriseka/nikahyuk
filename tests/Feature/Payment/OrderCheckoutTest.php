<?php

namespace Tests\Feature\Payment;

use App\Models\Couple;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\PlanTier;
use App\Models\User;
use App\Services\MayarService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (PlanTier::defaultDefinitions() as $tier) {
            PlanTier::create($tier);
        }
    }

    public function test_upgrade_page_renders_pricing_cards_and_order_history(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $order = Order::factory()->paid()->create([
            'couple_id' => $couple->id,
            'user_id' => $user->id,
            'plan_tier_code' => 'gold',
            'amount' => 199000,
        ]);

        $response = $this->actingAs($user)
            ->get(route('couple.upgrade.show', $couple));

        $response->assertOk();
        $response->assertSee('Pilihan Paket');
        $response->assertSee('Gold / VIP');
        $response->assertSee($order->order_number);
    }

    public function test_checkout_requires_terms_acceptance(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $response = $this->actingAs($user)
            ->post(route('couple.upgrade.checkout', $couple), [
                'plan' => 'silver',
                // terms_accepted is missing
            ]);

        $response->assertSessionHasErrors('terms_accepted');
        $this->assertEquals(0, Order::count());
    }

    public function test_checkout_creates_order_and_returns_charge_payload(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'silver',
                'payment_method' => 'qris',
                'terms_accepted' => 1,
            ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'status',
            'order_id',
            'order_number',
            'amount',
            'amount_formatted',
            'plan_name',
            'charge' => [
                'mode',
                'payment_method',
                'amount',
                'qr_url',
                'instructions',
            ],
        ]);

        $this->assertDatabaseHas('orders', [
            'couple_id' => $couple->id,
            'plan_tier_code' => 'silver',
            'amount' => 99000,
            'status' => Order::STATUS_PENDING,
        ]);
    }

    public function test_checkout_price_is_strictly_read_from_database(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        // Attempting to send a fake manipulated price in request body
        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'gold',
                'amount' => 500, // manipulated price
                'payment_method' => 'qris',
                'terms_accepted' => 1,
            ]);

        $response->assertOk();

        // Must take official DB price: 199000, ignoring 500
        $this->assertDatabaseHas('orders', [
            'couple_id' => $couple->id,
            'plan_tier_code' => 'gold',
            'amount' => 199000,
            'status' => Order::STATUS_PENDING,
        ]);
    }

    public function test_coupon_validation_endpoint(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $coupon = Coupon::create([
            'code' => 'TEST50',
            'name' => 'Diskon 50%',
            'discount_type' => Coupon::TYPE_PERCENTAGE,
            'discount_value' => 50,
            'max_discount_amount' => 50000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.coupon.validate', $couple), [
                'coupon_code' => 'TEST50',
                'plan' => 'silver',
            ]);

        $response->assertOk();
        $response->assertJson([
            'valid' => true,
            'coupon_code' => 'TEST50',
            'discount_amount' => 49500, // 50% of 99000
            'final_amount' => 49500,
        ]);
    }

    public function test_checkout_with_coupon_applies_discount_and_records_on_order(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $coupon = Coupon::create([
            'code' => 'HEMAT25K',
            'name' => 'Diskon 25k',
            'discount_type' => Coupon::TYPE_FIXED,
            'discount_value' => 25000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'silver',
                'coupon_code' => 'HEMAT25K',
                'payment_method' => 'bca_va',
                'terms_accepted' => 1,
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'amount' => 74000, // 99000 - 25000
            'original_amount' => 99000,
            'discount_amount' => 25000,
            'coupon_code' => 'HEMAT25K',
        ]);

        $this->assertDatabaseHas('orders', [
            'couple_id' => $couple->id,
            'plan_tier_code' => 'silver',
            'original_amount' => 99000,
            'discount_amount' => 25000,
            'amount' => 74000,
            'coupon_code' => 'HEMAT25K',
            'status' => Order::STATUS_PENDING,
        ]);
    }

    public function test_checkout_with_bca_va_returns_va_number(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'silver',
                'payment_method' => 'bca_va',
                'terms_accepted' => 1,
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'charge' => [
                'payment_method' => 'bca_va',
                'bank_name' => 'BCA',
            ],
        ]);

        $this->assertNotEmpty($response->json('charge.va_number'));
    }

    public function test_checkout_with_mandiri_va_returns_va_number(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'gold',
                'payment_method' => 'mandiri_va',
                'terms_accepted' => 1,
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'charge' => [
                'payment_method' => 'mandiri_va',
                'bank_name' => 'MANDIRI',
            ],
        ]);

        $this->assertNotEmpty($response->json('charge.va_number'));
    }

    public function test_bronze_couple_can_upgrade_to_silver_or_gold(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'bronze',
        ]);

        // 1. Bronze upgrading to Gold
        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'gold',
                'terms_accepted' => 1,
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'plan_name' => 'Gold / VIP',
        ]);
    }

    public function test_gold_couple_cannot_buy_or_upgrade_any_plans(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'gold',
        ]);

        // Attempting to buy silver
        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'silver',
                'terms_accepted' => 1,
            ]);

        $response->assertStatus(422);
        $response->assertJson([
            'status' => 'error',
            'message' => 'Anda telah memiliki paket tertinggi (Gold / VIP). Seluruh fitur eksklusif telah aktif.',
        ]);

        // Attempting to buy gold again
        $responseGold = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'gold',
                'terms_accepted' => 1,
            ]);

        $responseGold->assertStatus(422);
    }

    public function test_couple_cannot_downgrade_or_repurchase_lower_or_current_tier(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        // Silver trying to buy Bronze
        $responseBronze = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'bronze',
                'terms_accepted' => 1,
            ]);

        $responseBronze->assertStatus(422);
        $responseBronze->assertJson([
            'status' => 'error',
            'message' => "Anda saat ini berada pada paket 'Silver / Pro'. Anda hanya dapat melakukan upgrade ke paket yang lebih tinggi.",
        ]);

        // Silver trying to buy Silver again
        $responseSilver = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'silver',
                'terms_accepted' => 1,
            ]);

        $responseSilver->assertStatus(422);
    }

    public function test_couple_can_view_invoice_for_their_order(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'silver',
        ]);

        $order = Order::factory()->paid()->create([
            'couple_id' => $couple->id,
            'user_id' => $user->id,
            'plan_tier_code' => 'silver',
            'amount' => 99000,
        ]);

        $response = $this->actingAs($user)
            ->get(route('couple.upgrade.order', [$couple, $order]));

        $response->assertOk();
        $response->assertSee('Bukti Transaksi / Invoice');
        $response->assertSee('#'.$order->order_number);
        $response->assertSee('Lunas / Sukses');
    }

    public function test_couple_can_sync_order_status_via_api(): void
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
            'amount' => 199000,
            'status' => Order::STATUS_PENDING,
        ]);

        // Mock MayarService to simulate settled payment
        $mockMayar = $this->mock(MayarService::class);
        $mockMayar->shouldReceive('syncOrderStatus')
            ->once()
            ->withArgs(function ($argOrder) use ($order) {
                return $argOrder->id === $order->id;
            })
            ->andReturnUsing(function ($argOrder) use ($couple) {
                $argOrder->update([
                    'status' => Order::STATUS_PAID,
                    'payment_type' => 'gopay',
                    'paid_at' => now(),
                ]);
                $couple->update(['plan' => 'gold']);

                return true;
            });

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.order.sync', [$couple, $order]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'is_paid' => true,
            'plan' => 'gold',
        ]);

        $this->assertEquals(Order::STATUS_PAID, $order->fresh()->status);
        $this->assertEquals('gold', $couple->fresh()->plan);
    }

    public function test_couple_can_change_payment_method_for_pending_order(): void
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
            'payment_type' => 'qris',
        ]);

        $oldNumber = $order->order_number;

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.order.change-payment-method', [$couple, $order]), [
                'payment_method' => 'bca_va',
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'charge' => [
                'payment_method' => 'bca_va',
                'bank_name' => 'BCA',
            ],
        ]);

        $order->refresh();
        $this->assertEquals('bca_va', $order->payment_type);
        $this->assertNotEquals($oldNumber, $order->order_number);
        $this->assertNotEmpty($order->payment_payload['va_number']);
    }

    public function test_couple_can_cancel_pending_order(): void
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
            'amount' => 199000,
            'status' => Order::STATUS_PENDING,
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.order.cancel', [$couple, $order]));

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'message' => 'Pesanan berhasil dibatalkan.',
        ]);

        $this->assertEquals(Order::STATUS_CANCELLED, $order->fresh()->status);
    }

    public function test_checkout_supports_all_mayar_payment_channels(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $channels = [
            'qris', 'bca_va', 'mandiri_va', 'bni_va', 'bri_va', 'permata_va',
            'cimb_va', 'bsi_va', 'other_va', 'gopay', 'shopeepay', 'dana', 'ovo',
            'linkaja', 'alfamart', 'mayar_hosted',
        ];

        foreach ($channels as $channel) {
            $response = $this->actingAs($user)
                ->postJson(route('couple.upgrade.checkout', $couple), [
                    'plan' => 'silver',
                    'payment_method' => $channel,
                    'terms_accepted' => 1,
                ]);

            $response->assertOk();
            $response->assertJsonStructure([
                'status',
                'order_id',
                'order_number',
                'charge',
            ]);
        }

        // Unsupported channels should fail validation
        $invalidChannels = ['indomaret', 'credit_card', 'kredivo', 'akulaku', 'snap'];
        foreach ($invalidChannels as $channel) {
            $response = $this->actingAs($user)
                ->postJson(route('couple.upgrade.checkout', $couple), [
                    'plan' => 'silver',
                    'payment_method' => $channel,
                    'terms_accepted' => 1,
                ]);

            $response->assertStatus(422);
        }
    }

    public function test_mayar_service_channel_mapping(): void
    {
        $mayar = app(MayarService::class);

        $this->assertEquals('qris', $mayar->mapPaymentMethodToMayarChannel('qris'));
        $this->assertEquals('va/bca', $mayar->mapPaymentMethodToMayarChannel('bca_va'));
        $this->assertEquals('va/mandiri', $mayar->mapPaymentMethodToMayarChannel('mandiri_va'));
        $this->assertEquals('va/bni', $mayar->mapPaymentMethodToMayarChannel('bni_va'));
        $this->assertEquals('va/bri', $mayar->mapPaymentMethodToMayarChannel('bri_va'));
        $this->assertEquals('va/permata', $mayar->mapPaymentMethodToMayarChannel('permata_va'));
        $this->assertEquals('va/cimb', $mayar->mapPaymentMethodToMayarChannel('cimb_va'));
        $this->assertEquals('va/bsi', $mayar->mapPaymentMethodToMayarChannel('bsi_va'));
        $this->assertEquals('va/other', $mayar->mapPaymentMethodToMayarChannel('other_va'));
        $this->assertEquals('ewallet/gopay', $mayar->mapPaymentMethodToMayarChannel('gopay'));
        $this->assertEquals('ewallet/shopeepay', $mayar->mapPaymentMethodToMayarChannel('shopeepay'));
        $this->assertEquals('ewallet/dana', $mayar->mapPaymentMethodToMayarChannel('dana'));
        $this->assertEquals('ewallet/ovo', $mayar->mapPaymentMethodToMayarChannel('ovo'));
        $this->assertEquals('outlet/alfamart', $mayar->mapPaymentMethodToMayarChannel('alfamart'));
        $this->assertNull($mayar->mapPaymentMethodToMayarChannel('credit_card'));
    }
}
