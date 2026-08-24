<?php

namespace Database\Factories;

use App\Models\BudgetCategory;
use App\Models\Couple;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BudgetCategory>
 */
class BudgetCategoryFactory extends Factory
{
    protected $model = BudgetCategory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'couple_id' => Couple::factory(),
            'name' => fake()->randomElement(['Katering & Konsumsi', 'Gedung & Venue', 'Dekorasi & Pelaminan', 'Busana & MUA']),
            'allocated_budget' => fake()->numberBetween(5000000, 50000000),
            'icon' => '🍽️',
            'sort_order' => 0,
        ];
    }
}
