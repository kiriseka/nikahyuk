<?php

namespace Database\Factories;

use App\Models\PlanTier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlanTier>
 */
class PlanTierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->slug(1),
            'name' => fake()->words(2, true),
            'price' => fake()->numberBetween(0, 200000),
            'max_guests' => fake()->randomElement([20, 100, 350, null]),
            'max_gallery_photos' => fake()->randomElement([4, 8, 20, null]),
            'max_events' => fake()->randomElement([2, 3, 5, null]),
            'max_gift_accounts' => fake()->randomElement([1, 2, 4, null]),
            'max_love_stories' => fake()->randomElement([1, 3, 6, null]),
            'can_remove_watermark' => fake()->boolean(25),
            'can_custom_music' => fake()->boolean(50),
            'can_calendar_sync' => fake()->boolean(75),
            'can_guest_segmentation' => fake()->boolean(50),
            'can_whatsapp_blaster' => fake()->boolean(50),
            'max_whatsapp_blast_batch' => fake()->randomElement([0, 50, 100, null]),
            'can_qr_checkin' => fake()->boolean(50),
            'can_photobooth' => fake()->boolean(50),
            'max_photobooth_frames' => fake()->randomElement([0, 3, null]),
            'max_photobooth_photos' => fake()->randomElement([0, 150, null]),
            'can_seating_chart' => fake()->boolean(50),
            'max_seating_tables' => fake()->randomElement([0, 15, null]),
            'can_gift_registry' => fake()->boolean(50),
            'max_gift_registries' => fake()->randomElement([0, 10, null]),
            'can_budget_planner' => fake()->boolean(75),
            'max_budget_expenses' => fake()->randomElement([0, 10, 40, null]),
            'can_bulk_download_album' => fake()->boolean(50),
            'max_bulk_download_photos' => fake()->randomElement([0, 50, 100, null]),
            'allowed_template_tiers' => ['free', 'bronze', 'silver', 'gold'],
            'badge_color' => 'amber',
            'description' => fake()->sentence(),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
