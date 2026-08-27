<?php

namespace Tests\Feature\Admin;

use App\Models\BrandSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_brand_settings_edit_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->get(route('admin.brand-settings.edit'));

        $response->assertOk();
        $response->assertSee('Identitas Brand, Alamat &amp; Kontak Layanan', false);
        $response->assertSee('TemanHidup');
    }

    public function test_admin_can_update_brand_and_contact_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->put(route('admin.brand-settings.update'), [
                'brand_name' => 'TemanHidup',
                'tagline' => 'Solusi Undangan Pernikahan Digital Mewah #1',
                'company_name' => 'PT Teman Hidup Nusantara',
                'email' => 'care@temanhidup.id',
                'phone' => '+62 811-9999-8888',
                'whatsapp_number' => '6281199998888',
                'address' => 'Jl. Sudirman No. 50, Jakarta Pusat',
                'operating_hours' => 'Senin – Minggu: 07.00 – 22.00 WIB',
                'instagram_url' => 'https://instagram.com/temanhidup',
                'facebook_url' => 'https://facebook.com/temanhidup',
                'tiktok_url' => 'https://tiktok.com/@temanhidup',
                'website_url' => 'https://temanhidup.my.id',
            ]);

        $response->assertRedirect(route('admin.brand-settings.edit'));
        $response->assertSessionHas('success');

        $setting = BrandSetting::current();
        $this->assertEquals('care@temanhidup.id', $setting->email);
        $this->assertEquals('PT Teman Hidup Nusantara', $setting->company_name);
        $this->assertEquals('Jl. Sudirman No. 50, Jakarta Pusat', $setting->address);
    }

    public function test_non_admin_cannot_access_brand_settings(): void
    {
        $coupleUser = User::factory()->create(['role' => 'couple']);

        $response = $this->actingAs($coupleUser)
            ->get(route('admin.brand-settings.edit'));

        $response->assertForbidden();
    }
}
