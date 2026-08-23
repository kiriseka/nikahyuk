<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\Guest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Guest>
 */
class GuestFactory extends Factory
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
            'name' => fake()->name(),
            'phone' => fake()->e164PhoneNumber(),
            'unique_token' => Str::random(32),
            'rsvp_status' => fake()->randomElement(['pending', 'attending', 'declined']),
            'party_size' => fake()->numberBetween(1, 4),
            'dietary_notes' => fake()->optional()->sentence(),
        ];
    }
}
