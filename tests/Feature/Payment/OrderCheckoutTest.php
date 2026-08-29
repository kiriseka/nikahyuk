<?php

namespace Tests\Feature\Payment;

use App\Models\Couple;
use App\Models\Order;
use App\Models\PlanTier;
use App\Models\User;
use App\Services\DuitkuService;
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
        $response->assertSee('#'.$order->order_number);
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

    public function test_payment_methods_endpoint_returns_active_channels_and_catalog(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $response = $this->actingAs($user)
            ->getJson(route('couple.upgrade.payment-methods', [$couple, 'amount' => 149000]));

        $response->assertOk();
        $response->assertJsonStructure([
            'status',
            'methods',
            'all_catalog',
        ]);
    }

    public function test_checkout_creates_order_with_chosen_payment_method_and_returns_reference(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'silver',
                'payment_method' => 'BT', // Permata VA
                'terms_accepted' => 1,
            ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'status',
            'order_number',
            'amount',
            'amount_formatted',
            'plan_name',
            'reference',
            'payment_url',
        ]);

        $this->assertDatabaseHas('orders', [
            'couple_id' => $couple->id,
            'plan_tier_code' => 'silver',
            'payment_type' => 'BT',
            'amount' => 99000,
            'status' => Order::STATUS_PENDING,
        ]);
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
            'message' => 'Anda telah memiliki paket tertinggi (Gold / VIP). Seluruh fitur eksklusif telah aktif dan Anda tidak dapat membeli paket lain.',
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

        // Mock DuitkuService to simulate settled payment
        $mockDuitku = $this->mock(DuitkuService::class);
        $mockDuitku->shouldReceive('syncOrderStatus')
            ->once()
            ->withArgs(function ($argOrder) use ($order) {
                return $argOrder->id === $order->id;
            })
            ->andReturnUsing(function ($argOrder) use ($couple) {
                $argOrder->update([
                    'status' => Order::STATUS_PAID,
                    'payment_type' => 'SP',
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
}
