<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\PhotoboothFrame;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PhotoboothFrame>
 */
class PhotoboothFrameFactory extends Factory
{
    protected $model = PhotoboothFrame::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'couple_id' => Couple::factory(),
            'name' => fake()->words(2, true).' Frame',
            'frame_path' => 'photobooth_frames/sample_frame.png',
            'aspect_ratio' => '1:1',
            'is_active' => true,
            'order' => 0,
        ];
    }
}
