<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Seed the 3 built-in invitation templates.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Elegant',
                'slug' => 'elegant',
                'description' => 'Mewah dan klasik. Warna emas & krem, font Cormorant Garamond. Cocok untuk pernikahan formal.',
                'preview_image_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Modern',
                'slug' => 'modern',
                'description' => 'Kontemporer dan berani. Dark navy dengan aksen merah koral. Cocok untuk pasangan modern.',
                'preview_image_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Rustic',
                'slug' => 'rustic',
                'description' => 'Hangat dan natural. Warna perkamen coklat, font IM Fell English. Cocok untuk nuansa pedesaan.',
                'preview_image_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Sunda Blue',
                'slug' => 'sunda-blue',
                'description' => 'Tradisional Sunda bernuansa Megamendung biru anggun. Dilengkapi ornamen gebyok kayu, animasi kupu-kupu 3D, cover amplop interaktif, dan floating dock navigation.',
                'preview_image_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Serenity Blossom',
                'slug' => 'serenity-blossom',
                'description' => 'Nuansa romantis nan menenangkan dengan perpaduan putih mutiara, dusty pink, dan serenity blue. Dilengkapi animasi kelopak bunga melayang, kupu-kupu interaktif, dan efek transisi halus.',
                'preview_image_path' => null,
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            Template::firstOrCreate(['slug' => $template['slug']], $template);
        }
    }
}
