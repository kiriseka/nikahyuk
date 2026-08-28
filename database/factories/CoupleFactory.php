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
        $bride = fake()->firstNameFemale();
        $groom = fake()->firstNameMale();

        return [
            'user_id' => User::factory()->couple(),
            'slug' => fake()->unique()->slug(2),
            'bride_name' => $bride.' '.fake()->lastName(),
            'bride_nickname' => $bride,
            'bride_parents' => 'Bpk. '.fake()->name('male').' & Ibu '.fake()->name('female'),
            'bride_instagram' => '@'.fake()->userName(),
            'groom_name' => $groom.' '.fake()->lastName(),
            'groom_nickname' => $groom,
            'groom_parents' => 'Bpk. '.fake()->name('male').' & Ibu '.fake()->name('female'),
            'groom_instagram' => '@'.fake()->userName(),
            'wedding_date' => fake()->dateTimeBetween('+1 month', '+6 months')->format('Y-m-d'),
            'wedding_time' => '08:00',
            'timezone' => 'Asia/Jakarta',
            'venue_name' => fake()->company().' Hall',
            'venue_address' => fake()->address(),
            'venue_lat' => -6.2088,
            'venue_lng' => 106.8456,
            'story' => fake()->paragraph(),
            'plan' => 'free',
            'is_active' => true,
            'is_onboarded' => true,
        ];
    }
}
