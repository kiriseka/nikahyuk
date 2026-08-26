<?php

namespace Database\Seeders;

use App\Models\MusicTrack;
use Illuminate\Database\Seeder;

class MusicTrackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tracks = [
            [
                'title' => 'Kecapi Suling Hariring Asih',
                'artist' => 'Gamelan Degung Tradisional',
                'category' => 'Tradisional Sunda',
                'file_path' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Janji Suci (Akustik Romantis)',
                'artist' => 'TemanHidup Acoustic Band',
                'category' => 'Pop Romantis',
                'file_path' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Canon in D (Wedding Piano Instrumental)',
                'artist' => 'Johann Pachelbel',
                'category' => 'Klasik Piano',
                'file_path' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Barakallahu Lakuma (Harmoni Nasyid)',
                'artist' => 'Maher Zain & Islamic Strings',
                'category' => 'Islami / Nasyid',
                'file_path' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Until I Found You (Fingerstyle Guitar)',
                'artist' => 'Stephen Sanchez Cover',
                'category' => 'Akustik Gitar',
                'file_path' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($tracks as $track) {
            MusicTrack::firstOrCreate(
                ['title' => $track['title']],
                $track
            );
        }
    }
}
