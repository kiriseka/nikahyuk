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
            'category' => fake()->randomElement(['regular', 'vip', 'family', 'close_friends']),
            'table_number' => fake()->optional()->bothify('Meja ##'),
            'dietary_notes' => fake()->optional()->sentence(),
            'custom_greeting' => fake()->optional()->sentence(),
        ];
    }

    public function vip(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'vip',
            'table_number' => 'VIP 01',
        ]);
    }

    public function family(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'family',
            'table_number' => 'Family A',
        ]);
    }

    public function regular(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'regular',
        ]);
    }

    public function checkedIn(): static
    {
        return $this->state(fn (array $attributes) => [
            'checkin_status' => 'checked_in',
            'checked_in_at' => now(),
            'checked_in_by' => 'Meja Resepsionis',
            'actual_pax' => $attributes['party_size'] ?? 1,
            'souvenir_claimed' => true,
            'souvenir_claimed_at' => now(),
        ]);
    }

    public function whatsappSent(): static
    {
        return $this->state(fn (array $attributes) => [
            'whatsapp_sent_at' => now(),
            'whatsapp_send_status' => 'sent',
            'whatsapp_sent_count' => 1,
        ]);
    }
}
