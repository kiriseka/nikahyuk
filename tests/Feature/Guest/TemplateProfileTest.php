<?php

namespace Tests\Feature\Guest;

use App\Models\Couple;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_templates_render_couple_profile_details(): void
    {
        $templates = [
            'elegant' => Template::factory()->create(['slug' => 'elegant', 'name' => 'Elegant']),
            'modern' => Template::factory()->create(['slug' => 'modern', 'name' => 'Modern']),
            'rustic' => Template::factory()->create(['slug' => 'rustic', 'name' => 'Rustic']),
            'sunda-blue' => Template::factory()->create(['slug' => 'sunda-blue', 'name' => 'Sunda Blue']),
        ];

        foreach ($templates as $slug => $template) {
            $user = User::factory()->couple()->create();
            $couple = Couple::factory()->create([
                'user_id' => $user->id,
                'template_id' => $template->id,
                'bride_name' => "Clarissa Putri ({$slug})",
                'bride_parents' => "Keluarga Bpk. Wijaya ({$slug})",
                'bride_instagram' => "@clarissa_{$slug}",
                'groom_name' => "Dimas Anggara ({$slug})",
                'groom_parents' => "Keluarga Bpk. Santoso ({$slug})",
                'groom_instagram' => "@dimas_{$slug}",
                'couple_photo' => "couples/1/couple_photo_{$slug}.webp",
            ]);

            $response = $this->get(route('invite.show', $couple));

            $response->assertOk();
            $response->assertSee("Clarissa Putri ({$slug})");
            $response->assertSee("Keluarga Bpk. Wijaya ({$slug})");
            $response->assertSee("clarissa_{$slug}");
            $response->assertSee("Dimas Anggara ({$slug})");
            $response->assertSee("Keluarga Bpk. Santoso ({$slug})");
            $response->assertSee("dimas_{$slug}");
            $response->assertSee("couple_photo_{$slug}.webp");
        }
    }
}
