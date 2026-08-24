<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\LoveStory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LoveStory>
 */
class LoveStoryFactory extends Factory
{
    protected $model = LoveStory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'couple_id' => Couple::factory(),
            'date_label' => fake()->year(),
            'title' => fake()->sentence(4),
            'story' => fake()->paragraph(2),
            'photo_path' => null,
            'order' => 0,
        ];
    }
}
