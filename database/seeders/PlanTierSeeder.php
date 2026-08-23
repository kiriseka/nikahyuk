<?php

namespace Database\Seeders;

use App\Models\PlanTier;
use Illuminate\Database\Seeder;

class PlanTierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (PlanTier::defaultDefinitions() as $tierData) {
            PlanTier::updateOrCreate(
                ['code' => $tierData['code']],
                $tierData
            );
        }
    }
}
