<?php

namespace Tests\Feature\Payment;

use App\Models\Couple;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\PlanTier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (PlanTier::defaultDefinitions() as $tier) {
            PlanTier::create($tier);
        }
    }

    public function test_admin_can_view_coupons_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $coupon = Coupon::factory()->create(['code' => 'HEMAT2026']);

        $response = $this->actingAs($admin)
            ->get(route('admin.coupons.index'));

        $response->assertOk();
        $response->assertSee('Kupon & Promo Diskon');
        $response->assertSee('HEMAT2026');
    }

    public function test_admin_can_create_new_coupon(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->post(route('admin.coupons.store'), [
                'code' => 'launch50',
                'name' => 'Launching Promo 50%',
                'description' => 'Potongan 50% hingga Rp 50.000',
                'discount_type' => 'percentage',
                'discount_value' => 50,
                'max_discount_amount' => 50000,
                'min_order_amount' => 50000,
                'target_user_type' => 'all',
                'target_roles' => ['couple', 'wo'],
                'target_plan_tiers' => ['silver', 'gold'],
                'max_uses_total' => 100,
                'max_uses_per_user' => 1,
                'starts_at' => now()->subDay()->format('Y-m-d\TH:i'),
                'expires_at' => now()->addMonth()->format('Y-m-d\TH:i'),
                'is_active' => 1,
            ]);

        $response->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseHas('coupons', [
            'code' => 'LAUNCH50',
            'name' => 'Launching Promo 50%',
            'discount_value' => 50,
            'max_discount_amount' => 50000,
            'is_active' => 1,
        ]);
    }

    public function test_admin_can_toggle_coupon_active_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $coupon = Coupon::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.coupons.toggle-active', $coupon));

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'is_active' => false,
        ]);

        $this->assertFalse($coupon->fresh()->is_active);
    }

    public function test_admin_can_update_coupon(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $coupon = Coupon::factory()->create(['code' => 'OLDCODE']);

        $response = $this->actingAs($admin)
            ->put(route('admin.coupons.update', $coupon), [
                'code' => 'NEWCODE',
                'name' => 'Updated Coupon Name',
                'discount_type' => 'fixed',
                'discount_value' => 30000,
                'target_user_type' => 'new_users_only',
                'max_uses_per_user' => 2,
                'is_active' => 1,
            ]);

        $response->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseHas('coupons', [
            'id' => $coupon->id,
            'code' => 'NEWCODE',
            'discount_value' => 30000,
            'target_user_type' => 'new_users_only',
        ]);
    }

    public function test_admin_can_delete_coupon(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $coupon = Coupon::factory()->create(['code' => 'TOBEDELETED']);

        $response = $this->actingAs($admin)
            ->delete(route('admin.coupons.destroy', $coupon));

        $response->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseMissing('coupons', ['code' => 'TOBEDELETED']);
    }

    public function test_couple_can_validate_coupon_via_api(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);

        $coupon = Coupon::factory()->fixed(25000)->create([
            'code' => 'DISKON25',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.validate-coupon', $couple), [
                'code' => 'diskon25',
                'plan' => 'silver',
            ]);

        $response->assertOk();
        $response->assertJson([
            'valid' => true,
            'coupon_code' => 'DISKON25',
            'original_amount' => 99000,
            'discount_amount' => 25000,
            'final_amount' => 74000,
            'is_free' => false,
        ]);
    }

    public function test_coupon_validation_fails_for_expired_coupon(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);

        Coupon::factory()->expired()->create(['code' => 'KADALUWARSA']);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.validate-coupon', $couple), [
                'code' => 'KADALUWARSA',
                'plan' => 'silver',
            ]);

        $response->assertStatus(422);
        $response->assertJson([
            'valid' => false,
        ]);
    }

    public function test_coupon_validation_fails_when_quota_exhausted(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);

        Coupon::factory()->create([
            'code' => 'QUOTAHABIS',
            'max_uses_total' => 5,
            'used_count' => 5,
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.validate-coupon', $couple), [
                'code' => 'QUOTAHABIS',
                'plan' => 'silver',
            ]);

        $response->assertStatus(422);
        $response->assertJson([
            'valid' => false,
        ]);
    }

    public function test_coupon_validation_respects_target_plan_tiers(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);

        Coupon::factory()->create([
            'code' => 'KHUSUSGOLD',
            'target_plan_tiers' => ['gold'],
        ]);

        // Trying on silver -> should fail
        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.validate-coupon', $couple), [
                'code' => 'KHUSUSGOLD',
                'plan' => 'silver',
            ]);

        $response->assertStatus(422);
        $response->assertJson(['valid' => false]);

        // Trying on gold -> should succeed
        $responseGold = $this->actingAs($user)
            ->postJson(route('couple.upgrade.validate-coupon', $couple), [
                'code' => 'KHUSUSGOLD',
                'plan' => 'gold',
            ]);

        $responseGold->assertOk();
        $responseGold->assertJson(['valid' => true]);
    }

    public function test_coupon_validation_respects_target_user_types_new_users_only(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);

        Coupon::factory()->forNewUsersOnly()->create([
            'code' => 'NEWUSERONLY',
        ]);

        // 1. Fresh user -> valid
        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.validate-coupon', $couple), [
                'code' => 'NEWUSERONLY',
                'plan' => 'silver',
            ]);
        $response->assertOk();

        // 2. User with prior paid order -> invalid
        Order::factory()->paid()->create([
            'user_id' => $user->id,
            'couple_id' => $couple->id,
        ]);

        $response2 = $this->actingAs($user)
            ->postJson(route('couple.upgrade.validate-coupon', $couple), [
                'code' => 'NEWUSERONLY',
                'plan' => 'silver',
            ]);
        $response2->assertStatus(422);
        $response2->assertJson(['valid' => false]);
    }

    public function test_checkout_with_coupon_applies_discount_and_records_order(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);

        $coupon = Coupon::factory()->fixed(30000)->create([
            'code' => 'POTONG30K',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'silver',
                'payment_method' => 'I1',
                'coupon_code' => 'POTONG30K',
                'terms_accepted' => 1,
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'success',
            'amount' => 69000, // 99000 - 30000
            'original_amount' => 99000,
            'discount_amount' => 30000,
            'coupon_code' => 'POTONG30K',
        ]);

        $this->assertDatabaseHas('orders', [
            'couple_id' => $couple->id,
            'coupon_id' => $coupon->id,
            'coupon_code' => 'POTONG30K',
            'original_amount' => 99000,
            'discount_amount' => 30000,
            'amount' => 69000,
            'status' => Order::STATUS_PENDING,
        ]);
    }

    public function test_100_percent_free_coupon_activates_tier_instantly_without_duitku_inquiry(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);

        $coupon = Coupon::factory()->percentage(100, null)->create([
            'code' => 'FREE100PERCENT',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.checkout', $couple), [
                'plan' => 'gold',
                'coupon_code' => 'FREE100PERCENT',
                'terms_accepted' => 1,
            ]);

        $response->assertOk();
        $response->assertJson([
            'status' => 'free_activated',
        ]);

        // Plan elevated to Gold
        $this->assertEquals('gold', $couple->fresh()->plan);

        // Order marked as PAID with 0 amount
        $this->assertDatabaseHas('orders', [
            'couple_id' => $couple->id,
            'coupon_id' => $coupon->id,
            'coupon_code' => 'FREE100PERCENT',
            'amount' => 0,
            'original_amount' => 199000,
            'discount_amount' => 199000,
            'status' => Order::STATUS_PAID,
        ]);

        // Usage counter incremented and usage row recorded
        $this->assertEquals(1, $coupon->fresh()->used_count);
        $this->assertDatabaseHas('coupon_usages', [
            'coupon_id' => $coupon->id,
            'couple_id' => $couple->id,
            'discount_amount' => 199000,
            'final_amount' => 0,
        ]);
    }

    public function test_coupon_cannot_be_used_more_than_allowed_times_per_user(): void
    {
        $user = User::factory()->create(['role' => 'couple']);
        $couple = Couple::factory()->create(['user_id' => $user->id, 'plan' => 'free']);

        $coupon = Coupon::factory()->fixed(20000)->create([
            'code' => 'ONCEONLY',
            'max_uses_per_user' => 1,
        ]);

        // First usage recorded
        CouponUsage::create([
            'coupon_id' => $coupon->id,
            'user_id' => $user->id,
            'couple_id' => $couple->id,
            'discount_amount' => 20000,
            'final_amount' => 79000,
            'used_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('couple.upgrade.validate-coupon', $couple), [
                'code' => 'ONCEONLY',
                'plan' => 'silver',
            ]);

        $response->assertStatus(422);
        $response->assertJson([
            'valid' => false,
            'message' => 'Anda telah mencapai batas maksimal penggunaan kupon ini (1x).',
        ]);
    }
}
