<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\GuestbookMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GuestbookMessage>
 */
class GuestbookMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'couple_id' => Couple::factory(),
            'guest_name' => fake()->name(),
            'message' => fake()->sentence(),
            'is_approved' => true,
        ];
    }
}
