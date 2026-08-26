<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\CoupleVideo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoupleVideo>
 */
class CoupleVideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $youtubeIds = ['dQw4w9WgXcQ', 'jNQXAC9IVRw', 'kJQP7kiw5Fk', 'OPf0YbXqDm0'];

        return [
            'couple_id' => Couple::factory(),
            'url' => 'https://www.youtube.com/watch?v='.$this->faker->randomElement($youtubeIds),
            'title' => $this->faker->optional()->sentence(4),
            'platform' => 'youtube',
            'sort_order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
