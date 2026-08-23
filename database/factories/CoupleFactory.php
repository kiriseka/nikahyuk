<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Couple>
 */
class CoupleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->couple(),
            'slug' => fake()->unique()->slug(2),
            'bride_name' => fake()->firstNameFemale(),
            'groom_name' => fake()->firstNameMale(),
            'wedding_date' => fake()->dateTimeBetween('+1 month', '+6 months')->format('Y-m-d'),
            'venue_name' => fake()->company().' Hall',
            'venue_address' => fake()->address(),
            'venue_lat' => -6.2088,
            'venue_lng' => 106.8456,
            'story' => fake()->paragraph(),
            'plan' => 'free',
            'is_active' => true,
        ];
    }
}
