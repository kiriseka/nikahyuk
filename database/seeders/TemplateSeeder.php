<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Seed built-in invitation templates.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Elegant',
                'slug' => 'elegant',
                'description' => 'Mewah dan klasik. Warna emas & krem, font Cormorant Garamond. Cocok untuk pernikahan formal.',
                'preview_image_path' => null,
                'tier' => 'free',
                'is_active' => true,
            ],
            [
                'name' => 'Modern',
                'slug' => 'modern',
                'description' => 'Kontemporer dan berani. Dark navy dengan aksen merah koral. Cocok untuk pasangan modern.',
                'preview_image_path' => null,
                'tier' => 'free',
                'is_active' => true,
            ],
            [
                'name' => 'Rustic',
                'slug' => 'rustic',
                'description' => 'Hangat dan natural. Warna perkamen coklat, font IM Fell English. Cocok untuk nuansa pedesaan.',
                'preview_image_path' => null,
                'tier' => 'free',
                'is_active' => true,
            ],
            [
                'name' => 'Cute Cartoon',
                'slug' => 'cute-cartoon',
                'description' => 'Tema ceria nan menggemaskan bergaya ilustrasi Kawaii doodle pastel, partikel hati & awan membal, ornamen selotip washi tape, dan buku cerita pop-up interaktif.',
                'preview_image_path' => null,
                'tier' => 'bronze',
                'is_active' => true,
            ],
            [
                'name' => 'Emerald Botanical',
                'slug' => 'emerald-botanical',
                'description' => 'Nuansa segar rumah kaca Victorian dengan dedaunan monstera & eucalyptus melayang, bingkai terarium geometris emas, dan animasi pintu ganda kaca mekar.',
                'preview_image_path' => null,
                'tier' => 'silver',
                'is_active' => true,
            ],
            [
                'name' => 'Boho Terracotta',
                'slug' => 'boho-terracotta',
                'description' => 'Gaya Bohemian hangat bernuansa tanah liat Terracotta, ilalang pampas berayun lembut, lengkungan arsitektur abstrak desert, dan partikel debu matahari keemasan.',
                'preview_image_path' => null,
                'tier' => 'silver',
                'is_active' => true,
            ],
            [
                'name' => 'Oceanic Glamour',
                'slug' => 'oceanic-glamour',
                'description' => 'Kesegaran pesisir Mediterania dengan partikel mutiara & gelembung laut berkilau, kontur ombak biru pirus bergelombang, kompas emas, dan transisi riak air.',
                'preview_image_path' => null,
                'tier' => 'silver',
                'is_active' => true,
            ],
            [
                'name' => 'Sunda Blue',
                'slug' => 'sunda-blue',
                'description' => 'Tradisional Sunda bernuansa Megamendung biru anggun. Dilengkapi ornamen gebyok kayu, animasi kupu-kupu 3D, cover amplop interaktif, dan floating dock navigation.',
                'preview_image_path' => null,
                'tier' => 'gold',
                'is_active' => true,
            ],
            [
                'name' => 'Serenity Blossom',
                'slug' => 'serenity-blossom',
                'description' => 'Nuansa romantis nan menenangkan dengan perpaduan putih mutiara, dusty pink, dan serenity blue. Dilengkapi animasi kelopak bunga melayang, kupu-kupu interaktif, dan efek transisi halus.',
                'preview_image_path' => null,
                'tier' => 'gold',
                'is_active' => true,
            ],
            [
                'name' => 'Javanese Keraton',
                'slug' => 'javanese-keraton',
                'description' => 'Kemegahan adat Keraton Jawa klasik dengan siluet Gunungan Wayang emas, motif Batik Sogan arang, kelopak melati melayang, dan gerbang joglo pembuka interaktif.',
                'preview_image_path' => null,
                'tier' => 'gold',
                'is_active' => true,
            ],
            [
                'name' => 'Minang Padang',
                'slug' => 'minang-padang',
                'description' => 'Kemilau adat Minangkabau Ranah Minang dengan atap lengkung Rumah Gadang Gonjong, tenun Songket emas marun, taburan kilau lentera, dan hiasan Suntiang mewah.',
                'preview_image_path' => null,
                'tier' => 'gold',
                'is_active' => true,
            ],
            [
                'name' => 'Japanese Zen',
                'slug' => 'japanese-zen',
                'description' => 'Estetika minimalis Wabi-Sabi Jepang dengan kelopak Sakura berguguran, pintu geser Shoji interaktif, lingkaran kuas Enso, ranting bambu berayun, dan cap stempel merah Hanko.',
                'preview_image_path' => null,
                'tier' => 'gold',
                'is_active' => true,
            ],
            [
                'name' => 'Celestial Starlight',
                'slug' => 'celestial-starlight',
                'description' => 'Keanggunan kosmik malam berbintang dengan partikel galaksi bercahaya, konstelasi zodiak berputar, fase bulan bercahaya, dan kartu kaca gelap glassmorphism.',
                'preview_image_path' => null,
                'tier' => 'gold',
                'is_active' => true,
            ],
            [
                'name' => 'Cyber Neon',
                'slug' => 'cyber-neon',
                'description' => 'Romansa modern futuristik bernuansa Synthwave Cyberpunk dengan garis grid neon berdenyut, partikel digital cyber, pemindai biometrik interaktif, dan kartu hologram.',
                'preview_image_path' => null,
                'tier' => 'gold',
                'is_active' => true,
            ],
            [
                'name' => 'Editorial Vogue',
                'slug' => 'editorial-vogue',
                'description' => 'Desain majalah mode Haute Couture berkelas tinggi dengan tipografi tegas, efek lipatan majalah gatefold, teks berjalan marquee, dan kontras monokrom merah scarlet.',
                'preview_image_path' => null,
                'tier' => 'gold',
                'is_active' => true,
            ],
            [
                'name' => 'Royal Emerald',
                'slug' => 'royal-emerald',
                'description' => 'Kemewahan botanical malam hari bernuansa Velvet Emerald & Lavish Gold Foil dengan pengalaman membaca manga per-halaman pada layar ponsel dan bottom navigation dock eksklusif.',
                'preview_image_path' => null,
                'tier' => 'gold',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            Template::updateOrCreate(['slug' => $template['slug']], $template);
        }
    }
}
