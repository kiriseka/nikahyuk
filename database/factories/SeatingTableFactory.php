<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\SeatingTable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SeatingTable>
 */
class SeatingTableFactory extends Factory
{
    protected $model = SeatingTable::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'couple_id' => Couple::factory(),
            'name' => 'Meja '.fake()->numberBetween(1, 20),
            'capacity' => fake()->randomElement([6, 8, 10, 12]),
            'shape' => 'round',
            'location_zone' => fake()->randomElement(['Area VIP Depan', 'Sayap Kiri', 'Sayap Kanan', 'Balkon Atas']),
            'notes' => fake()->sentence(),
            'sort_order' => 0,
        ];
    }
}
