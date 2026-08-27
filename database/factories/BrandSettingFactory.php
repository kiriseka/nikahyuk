<?php

namespace Database\Factories;

use App\Models\BrandSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BrandSetting>
 */
class BrandSettingFactory extends Factory
{
    protected $model = BrandSetting::class;

    public function definition(): array
    {
        return BrandSetting::defaults();
    }
}
