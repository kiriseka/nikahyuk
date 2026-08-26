<?php

namespace Tests\Feature;

use App\Models\Couple;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_successfully_for_guest(): void
    {
        Template::factory()->create([
            'name' => 'Javanese Keraton',
            'slug' => 'javanese-keraton',
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('TemanHidup');
        $response->assertSee('Undangan Digital Paling Elegan', false);
        $response->assertSee('Fitur All-in-One');
        $response->assertSee('Pilihan Paket Fleksibel');
        $response->assertSee('Javanese Keraton');
        $response->assertSee('Masuk Akun');
        $response->assertSee('Buat Undangan Gratis');
    }

    public function test_landing_page_renders_successfully_for_authenticated_couple(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee('Dashboard Mempelai');
    }

    public function test_landing_page_renders_successfully_for_authenticated_admin(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee('Admin Portal');
    }
}
