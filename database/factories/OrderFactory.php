<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\Order;
use App\Models\PlanTier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'order_number' => Order::generateOrderNumber(),
            'couple_id' => Couple::factory(),
            'user_id' => User::factory(),
            'plan_tier_code' => PlanTier::CODE_SILVER,
            'amount' => 99000,
            'status' => Order::STATUS_PENDING,
            'snap_token' => 'mock-ref-'.$this->faker->uuid(),
            'reference' => 'DUITKU-'.$this->faker->uuid(),
            'payment_url' => 'https://sandbox.duitku.com/topup/topupdirectv2.aspx?ref=mock',
            'payment_type' => 'SP',
            'payment_payload' => null,
            'paid_at' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Order::STATUS_PAID,
            'paid_at' => now(),
        ]);
    }
}
