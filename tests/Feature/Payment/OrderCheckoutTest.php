<?php

namespace Tests\Feature\Payment;

use App\Models\Couple;
use App\Models\Order;
use App\Models\PlanTier;
use App\Models\User;
use App\Services\MidtransService;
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

    public function test_checkout_creates_order_and_returns_snap_token(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'plan' => 'free',
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'silver',
                'terms_accepted' => 1,
            ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'status',
            'order_number',
            'amount',
            'amount_formatted',
            'plan_name',
            'snap_token',
        ]);

        $this->assertDatabaseHas('orders', [
            'couple_id' => $couple->id,
            'plan_tier_code' => 'silver',
            'amount' => 99000,
            'status' => Order::STATUS_PENDING,
        ]);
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

        // Mock MidtransService to simulate settled payment
        $mockMidtrans = $this->mock(MidtransService::class);
        $mockMidtrans->shouldReceive('syncOrderStatus')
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
}
