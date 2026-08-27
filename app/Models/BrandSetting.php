<?php

namespace App\Models;

use Database\Factories\BrandSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'brand_name',
    'tagline',
    'company_name',
    'email',
    'phone',
    'whatsapp_number',
    'address',
    'operating_hours',
    'instagram_url',
    'facebook_url',
    'tiktok_url',
    'website_url',
])]
class BrandSetting extends Model
{
    /** @use HasFactory<BrandSettingFactory> */
    use HasFactory;

    /**
     * Default brand configuration definitions.
     */
    public static function defaults(): array
    {
        return [
            'brand_name' => 'TemanHidup',
            'tagline' => 'Platform Undangan Pernikahan Digital & Manajemen Resepsi #1 di Indonesia',
            'company_name' => 'PT Teman Hidup Digital',
            'email' => 'support@temanhidup.id',
            'phone' => '+62 812-3456-7890',
            'whatsapp_number' => '6281234567890',
            'address' => 'Jl. Kemang Raya No. 18, Mampang Prapatan, Jakarta Selatan, DKI Jakarta 12730, Indonesia',
            'operating_hours' => 'Senin – Sabtu: 08.00 – 21.00 WIB',
            'instagram_url' => 'https://instagram.com/temanhidup.official',
            'facebook_url' => 'https://facebook.com/temanhidup.official',
            'tiktok_url' => 'https://tiktok.com/@temanhidup.official',
            'website_url' => 'https://temanhidup.my.id',
        ];
    }

    /**
     * Get or initialize current active brand settings.
     */
    public static function current(): self
    {
        $setting = static::first();

        if (! $setting) {
            $setting = static::create(static::defaults());
        }

        return $setting;
    }

    /**
     * WhatsApp direct click-to-chat URL.
     */
    public function getWhatsappUrlAttribute(): string
    {
        $cleanNumber = preg_replace('/[^0-9]/', '', $this->whatsapp_number ?: '6281234567890');
        if (str_starts_with($cleanNumber, '0')) {
            $cleanNumber = '62'.substr($cleanNumber, 1);
        }

        return "https://wa.me/{$cleanNumber}?text=".urlencode('Halo TemanHidup, saya butuh bantuan terkait undangan digital.');
    }
}
