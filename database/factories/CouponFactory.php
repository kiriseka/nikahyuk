<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->lexify('PROMO???')),
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'discount_type' => Coupon::TYPE_PERCENTAGE,
            'discount_value' => 20,
            'max_discount_amount' => 50000,
            'min_order_amount' => 0,
            'target_user_type' => Coupon::TARGET_ALL,
            'target_roles' => ['couple'],
            'target_plan_tiers' => null, // all tiers
            'max_uses_total' => 100,
            'max_uses_per_user' => 1,
            'used_count' => 0,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonth(),
            'is_active' => true,
        ];
    }

    public function fixed(int $amount = 25000): static
    {
        return $this->state(fn () => [
            'discount_type' => Coupon::TYPE_FIXED,
            'discount_value' => $amount,
            'max_discount_amount' => null,
        ]);
    }

    public function percentage(int $percent = 50, ?int $maxCap = 100000): static
    {
        return $this->state(fn () => [
            'discount_type' => Coupon::TYPE_PERCENTAGE,
            'discount_value' => $percent,
            'max_discount_amount' => $maxCap,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'expires_at' => now()->subDay(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }

    public function forNewUsersOnly(): static
    {
        return $this->state(fn () => [
            'target_user_type' => Coupon::TARGET_NEW_USERS,
        ]);
    }

    public function forOldUsersOnly(): static
    {
        return $this->state(fn () => [
            'target_user_type' => Coupon::TARGET_OLD_USERS,
        ]);
    }

    public function forRoles(array $roles): static
    {
        return $this->state(fn () => [
            'target_roles' => $roles,
        ]);
    }
}
