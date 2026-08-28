<?php

namespace Tests\Feature\Couple;

use App\Models\Couple;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    protected Template $template;

    protected function setUp(): void
    {
        parent::setUp();

        $this->template = Template::create([
            'name' => 'Elegant Classic',
            'slug' => 'elegant',
            'description' => 'Tema klasik bernuansa emas',
            'view_path' => 'guest.templates.elegant.show',
            'thumbnail' => '/images/templates/elegant.jpg',
            'tier' => 'free',
            'is_active' => true,
        ]);
    }

    public function test_new_couple_is_redirected_to_onboarding_wizard_from_dashboard(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'slug' => 'amanda-rizky',
            'is_onboarded' => false,
        ]);

        $response = $this->actingAs($user)->get(route('couple.dashboard', $couple));

        $response->assertRedirect(route('couple.onboarding', $couple));
    }

    public function test_couple_can_view_onboarding_wizard_screen(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'slug' => 'amanda-rizky',
            'is_onboarded' => false,
        ]);

        $response = $this->actingAs($user)->get(route('couple.onboarding', $couple));

        $response->assertOk();
        $response->assertSee('Siapa Pasangan yang Berbahagia?');
    }

    public function test_couple_can_submit_onboarding_details_successfully(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'slug' => 'temp-slug',
            'template_id' => $this->template->id,
            'is_onboarded' => false,
        ]);

        $response = $this->actingAs($user)->post(route('couple.onboarding.save', $couple), [
            'bride_name' => 'Amanda Putri',
            'bride_nickname' => 'Amanda',
            'groom_name' => 'Rizky Pratama',
            'groom_nickname' => 'Rizky',
            'wedding_date' => '2026-11-20',
            'wedding_time' => '09:00',
            'timezone' => 'Asia/Jakarta',
            'slug' => 'amanda-rizky-wedding',
            'template_id' => $this->template->id,
        ]);

        $response->assertRedirect(route('couple.dashboard', ['couple' => 'amanda-rizky-wedding']));

        $couple->refresh();
        $this->assertEquals('amanda-rizky-wedding', $couple->slug);
        $this->assertEquals('Amanda Putri', $couple->bride_name);
        $this->assertEquals('Rizky Pratama', $couple->groom_name);
        $this->assertTrue($couple->is_onboarded);
    }

    public function test_couple_can_skip_onboarding(): void
    {
        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'slug' => 'amanda-skip',
            'is_onboarded' => false,
        ]);

        $response = $this->actingAs($user)->post(route('couple.onboarding.skip', $couple));

        $response->assertRedirect(route('couple.dashboard', $couple));

        $couple->refresh();
        $this->assertTrue($couple->is_onboarded);
    }
}
