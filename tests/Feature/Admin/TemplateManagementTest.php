<?php

namespace Tests\Feature\Admin;

use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_templates_list(): void
    {
        $admin = User::factory()->admin()->create();
        $template = Template::factory()->create(['name' => 'Royal Heritage']);

        $response = $this->actingAs($admin)->get(route('admin.templates.index'));

        $response->assertOk();
        $response->assertSee('Royal Heritage');
    }

    public function test_admin_can_create_a_template(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.templates.store'), [
            'name' => 'Minimalist Emerald',
            'slug' => 'minimalist-emerald',
            'description' => 'Desain minimalis bernuansa hijau zamrud.',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.templates.index'));
        $this->assertDatabaseHas('templates', [
            'name' => 'Minimalist Emerald',
            'slug' => 'minimalist-emerald',
            'is_active' => 1,
        ]);
    }

    public function test_admin_can_toggle_template_active_status(): void
    {
        $admin = User::factory()->admin()->create();
        $template = Template::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.templates.toggle-active', $template));

        $response->assertRedirect();
        $this->assertDatabaseHas('templates', [
            'id' => $template->id,
            'is_active' => 0,
        ]);
    }
}
