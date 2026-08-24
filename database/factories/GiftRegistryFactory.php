<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\GiftRegistry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GiftRegistry>
 */
class GiftRegistryFactory extends Factory
{
    protected $model = GiftRegistry::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'couple_id' => Couple::factory(),
            'title' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'price_estimate' => fake()->numberBetween(250000, 5000000),
            'product_url' => 'https://tokopedia.com/item',
            'image_path' => null,
            'is_cashless_crowdfunding' => false,
            'target_amount' => null,
            'current_amount' => 0,
            'claimed_by_guest_name' => null,
            'claimed_by_guest_phone' => null,
            'is_claimed' => false,
            'order' => 0,
        ];
    }
}
