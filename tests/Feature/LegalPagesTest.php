<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_terms_page_is_accessible_and_displays_content(): void
    {
        $response = $this->get(route('pages.terms'));

        $response->assertOk();
        $response->assertSee('Syarat dan Ketentuan Layanan');
        $response->assertSee('Pemberian Lisensi Penggunaan');
        $response->assertSee('Midtrans');
    }

    public function test_privacy_page_is_accessible_and_displays_content(): void
    {
        $response = $this->get(route('pages.privacy'));

        $response->assertOk();
        $response->assertSee('Kebijakan Privasi');
        $response->assertSee('Perlindungan Data Pribadi');
    }

    public function test_refund_policy_page_is_accessible_and_displays_content(): void
    {
        $response = $this->get(route('pages.refund'));

        $response->assertOk();
        $response->assertSee('Kebijakan Pengembalian Dana');
        $response->assertSee('Digital Goods');
    }

    public function test_contact_page_is_accessible_and_displays_content(): void
    {
        $response = $this->get(route('pages.contact'));

        $response->assertOk();
        $response->assertSee('Hubungi Kami');
        $response->assertSee('support@temanhidup.id');
    }
}
