<?php

namespace Tests\Feature\Guest;

use App\Models\Couple;
use App\Models\Event;
use App\Models\GalleryPhoto;
use App\Models\GiftAccount;
use App\Models\Template;
use App\Models\User;
use Database\Seeders\PlanTierSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AllTemplatesVisualBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PlanTierSeeder::class);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function allTemplatesSlugProvider(): array
    {
        return [
            'Elegant' => ['elegant'],
            'Modern' => ['modern'],
            'Rustic' => ['rustic'],
            'Boho Terracotta' => ['boho-terracotta'],
            'Celestial Starlight' => ['celestial-starlight'],
            'Cute Cartoon' => ['cute-cartoon'],
            'Cyber Neon' => ['cyber-neon'],
            'Editorial Vogue' => ['editorial-vogue'],
            'Emerald Botanical' => ['emerald-botanical'],
            'Japanese Zen' => ['japanese-zen'],
            'Javanese Keraton' => ['javanese-keraton'],
            'Minang Padang' => ['minang-padang'],
            'Oceanic Glamour' => ['oceanic-glamour'],
            'Sunda Blue' => ['sunda-blue'],
            'Serenity Blossom' => ['serenity-blossom'],
            'Royal Emerald' => ['royal-emerald'],
        ];
    }

    #[DataProvider('allTemplatesSlugProvider')]
    public function test_template_renders_successfully_in_guest_mode(string $slug): void
    {
        $template = Template::factory()->create([
            'name' => ucwords(str_replace('-', ' ', $slug)),
            'slug' => $slug,
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'test-couple-'.$slug,
            'bride_name' => 'Adinda Putri',
            'bride_nickname' => 'Dinda',
            'groom_name' => 'Bima Satria',
            'groom_nickname' => 'Bima',
            'venue_name' => 'Grand Heritage Ballroom',
            'wedding_date' => now()->addDays(30),
        ]);

        Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Akad Nikah',
            'start_time' => now()->addDays(30),
        ]);

        GalleryPhoto::factory()->create([
            'couple_id' => $couple->id,
        ]);

        GiftAccount::factory()->create([
            'couple_id' => $couple->id,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'Bima Satria',
        ]);

        $response = $this->get(route('invite.show', $couple->slug));

        $response->assertOk();
        $response->assertSee('Adinda Putri');
        $response->assertSee('Bima Satria');
        $response->assertDontSee('NikahYuk');
    }

    #[DataProvider('allTemplatesSlugProvider')]
    public function test_template_renders_successfully_in_visual_builder_mode(string $slug): void
    {
        $template = Template::factory()->create([
            'name' => ucwords(str_replace('-', ' ', $slug)),
            'slug' => $slug,
        ]);

        $user = User::factory()->couple()->create();
        $couple = Couple::factory()->create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'builder-couple-'.$slug,
            'bride_name' => 'Citra Lestari',
            'bride_nickname' => 'Citra',
            'groom_name' => 'Dimas Anggara',
            'groom_nickname' => 'Dimas',
            'venue_name' => 'The Royal Garden',
            'wedding_date' => now()->addDays(60),
        ]);

        Event::factory()->create([
            'couple_id' => $couple->id,
            'title' => 'Resepsi Pernikahan',
            'start_time' => now()->addDays(60),
        ]);

        GalleryPhoto::factory()->create([
            'couple_id' => $couple->id,
        ]);

        $response = $this->actingAs($user)->get(route('couple.builder.index', $couple));

        $response->assertOk();
        $response->assertSee('temanhidup-live-builder');
        $response->assertSee('builder-sections-main-container');
        $response->assertSee('data-builder-field', false);
        $response->assertSee('data-builder-section', false);
        $response->assertSee('Citra Lestari');
        $response->assertSee('Dimas Anggara');
        $response->assertDontSee('NikahYuk');
    }
}
