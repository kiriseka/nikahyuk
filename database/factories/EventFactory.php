<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startTime = fake()->dateTimeBetween('+1 month', '+6 months');

        return [
            'couple_id' => Couple::factory(),
            'title' => fake()->randomElement(['Akad Nikah', 'Resepsi Pernikahan', 'Pemberkatan Nikah', 'Pengajian & Doa Bersama']),
            'description' => fake()->sentence(),
            'start_time' => $startTime,
            'end_time' => (clone $startTime)->modify('+3 hours'),
            'location' => fake()->company().' Ballroom',
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
