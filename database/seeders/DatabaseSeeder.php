<?php

namespace Database\Seeders;

use App\Models\Couple;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed templates and plan tiers
        $this->call(PlanTierSeeder::class);
        $this->call(TemplateSeeder::class);
        $this->call(MusicTrackSeeder::class);

        // Create admin account
        User::firstOrCreate(
            ['email' => 'admin@temanhidup.my.id'],
            [
                'name' => 'TemanHidup Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create a demo couple account for development
        $elegantTemplate = Template::where('slug', 'elegant')->first();

        $demoUser = User::firstOrCreate(
            ['email' => 'demo@temanhidup.my.id'],
            [
                'name' => 'Demo Couple',
                'password' => Hash::make('password'),
                'role' => 'couple',
            ]
        );

        Couple::firstOrCreate(
            ['user_id' => $demoUser->id],
            [
                'template_id' => $elegantTemplate?->id,
                'slug' => 'budi-dan-ani',
                'bride_name' => 'Ani Rahayu',
                'groom_name' => 'Budi Santoso',
                'wedding_date' => now()->addMonths(3)->toDateString(),
                'venue_name' => 'Gedung Serbaguna Harmoni',
                'venue_address' => 'Jl. Harmoni No. 1, Jakarta Pusat',
                'venue_lat' => -6.1675,
                'venue_lng' => 106.8271,
                'story' => "Kami bertemu di bangku kuliah tahun 2018, dan sejak saat itu tidak pernah berpisah. Perjalanan panjang ini akhirnya membawa kami ke momen yang paling indah.\n\nKami mengundang Anda untuk berbagi kebahagiaan di hari yang paling bersejarah dalam hidup kami.",
                'plan' => 'free',
                'is_active' => true,
            ]
        );
    }
}
