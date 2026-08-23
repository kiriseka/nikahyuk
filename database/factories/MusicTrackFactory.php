<?php

namespace Database\Factories;

use App\Models\MusicTrack;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MusicTrack>
 */
class MusicTrackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Tradisional Sunda', 'Pop Romantis', 'Klasik Piano', 'Islami', 'Akustik'];

        return [
            'title' => fake()->words(3, true),
            'artist' => fake()->name(),
            'category' => fake()->randomElement($categories),
            'file_path' => 'music-library/sample_'.fake()->uuid().'.mp3',
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
