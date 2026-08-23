<?php

namespace Database\Factories;

use App\Models\Couple;
use App\Models\PhotoboothPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PhotoboothPhoto>
 */
class PhotoboothPhotoFactory extends Factory
{
    protected $model = PhotoboothPhoto::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'couple_id' => Couple::factory(),
            'guest_id' => null,
            'guest_name' => fake()->name(),
            'photo_path' => 'photobooth_photos/sample_photo.jpg',
            'caption' => fake()->sentence(),
            'is_approved' => true,
        ];
    }
}
