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
            'name' => 'Kupon Diskon '.$this->faker->words(2, true),
            'description' => 'Diskon promo khusus untuk upgrade paket undangan.',
            'discount_type' => Coupon::TYPE_PERCENTAGE,
            'discount_value' => 20,
            'max_discount_amount' => 50000,
            'min_order_amount' => 0,
            'applicable_plans' => null,
            'usage_limit' => 100,
            'used_count' => 0,
            'usage_limit_per_user' => 1,
            'expires_at' => now()->addMonths(3),
            'is_active' => true,
        ];
    }

    public function percentage(int $percent = 50, ?int $maxDiscount = null): static
    {
        return $this->state(fn (array $attributes) => [
            'discount_type' => Coupon::TYPE_PERCENTAGE,
            'discount_value' => $percent,
            'max_discount_amount' => $maxDiscount,
        ]);
    }

    public function fixed(int $amount = 25000): static
    {
        return $this->state(fn (array $attributes) => [
            'discount_type' => Coupon::TYPE_FIXED,
            'discount_value' => $amount,
            'max_discount_amount' => null,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expires_at' => now()->subDay(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
