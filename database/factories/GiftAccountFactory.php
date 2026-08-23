<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\GiftAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GiftAccount>
 */
class GiftAccountFactory extends Factory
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
            'type' => 'bank_transfer',
            'bank_name' => fake()->randomElement(['BCA', 'Mandiri', 'BRI', 'BNI', 'GoPay', 'OVO']),
            'account_number' => fake()->numerify('##########'),
            'account_name' => fake()->name(),
            'phone_number' => fake()->phoneNumber(),
            'address' => null,
            'qr_code_path' => null,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    /**
     * State for QRIS gift type.
     */
    public function qris(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'qris',
            'bank_name' => 'QRIS All Payment',
            'account_number' => null,
            'account_name' => 'Budi & Ani',
            'qr_code_path' => 'qr/demo_qris.png',
            'address' => null,
        ]);
    }

    /**
     * State for Physical Gift / Address type.
     */
    public function address(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'address',
            'bank_name' => 'Alamat Pengiriman Kado',
            'account_number' => null,
            'account_name' => fake()->name().' (Mempelai)',
            'phone_number' => '081234567890',
            'address' => fake()->address(),
            'qr_code_path' => null,
        ]);
    }
}
