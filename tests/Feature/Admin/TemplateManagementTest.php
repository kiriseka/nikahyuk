<?php

namespace Tests\Feature\Admin;

use App\Models\Couple;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class TemplateManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // Clean up any test generated template files
        $testDir = resource_path('views/guest/templates/test-custom-theme');
        if (File::exists($testDir)) {
            File::deleteDirectory($testDir);
        }

        $testDir2 = resource_path('views/guest/templates/minimalist-emerald');
        if (File::exists($testDir2)) {
            File::deleteDirectory($testDir2);
        }

        parent::tearDown();
    }

    public function test_admin_can_view_templates_list(): void
    {
        $admin = User::factory()->admin()->create();
        $template = Template::factory()->create(['name' => 'Royal Heritage']);

        $response = $this->actingAs($admin)->get(route('admin.templates.index'));

        $response->assertOk();
        $response->assertSee('Royal Heritage');
    }

    public function test_admin_can_view_create_template_form(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.templates.create'));

        $response->assertOk();
        $response->assertSee('Tambah Template');
        $response->assertSee('show.blade.php');
    }

    public function test_admin_can_view_edit_template_form(): void
    {
        $admin = User::factory()->admin()->create();
        $template = Template::factory()->create(['slug' => 'elegant']);

        $response = $this->actingAs($admin)->get(route('admin.templates.edit', $template));

        $response->assertOk();
        $response->assertSee('Edit Template');
    }

    public function test_admin_can_create_a_template_with_blade_code(): void
    {
        $admin = User::factory()->admin()->create();

        $customBlade = '<div class="custom-wedding-invitation"><h1>{{ $couple->bride_name }} & {{ $couple->groom_name }}</h1></div>';

        $response = $this->actingAs($admin)->post(route('admin.templates.store'), [
            'name' => 'Test Custom Theme',
            'slug' => 'test-custom-theme',
            'description' => 'Desain kustom oleh administrator.',
            'blade_content' => $customBlade,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.templates.index'));
        $this->assertDatabaseHas('templates', [
            'name' => 'Test Custom Theme',
            'slug' => 'test-custom-theme',
            'is_active' => 1,
        ]);

        $createdFilePath = resource_path('views/guest/templates/test-custom-theme/show.blade.php');
        $this->assertTrue(File::exists($createdFilePath));
        $this->assertEquals($customBlade, File::get($createdFilePath));
    }

    public function test_admin_can_update_template_and_its_blade_code(): void
    {
        $admin = User::factory()->admin()->create();
        $template = Template::factory()->create(['slug' => 'test-custom-theme']);

        $updatedBlade = '<div class="updated-view"><h2>Selamat Menikah {{ $couple->bride_name }}</h2></div>';

        $response = $this->actingAs($admin)->put(route('admin.templates.update', $template), [
            'name' => 'Updated Theme Name',
            'slug' => 'test-custom-theme',
            'description' => 'Deskripsi baru.',
            'blade_content' => $updatedBlade,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.templates.index'));
        $this->assertDatabaseHas('templates', [
            'id' => $template->id,
            'name' => 'Updated Theme Name',
        ]);

        $filePath = resource_path('views/guest/templates/test-custom-theme/show.blade.php');
        $this->assertTrue(File::exists($filePath));
        $this->assertEquals($updatedBlade, File::get($filePath));
    }

    public function test_admin_can_preview_template(): void
    {
        $admin = User::factory()->admin()->create();
        $template = Template::factory()->create(['slug' => 'elegant']);

        $response = $this->actingAs($admin)->get(route('admin.templates.preview', $template));
        $response->assertOk();
    }

    public function test_guest_views_invitation_using_admin_assigned_template(): void
    {
        $template = Template::factory()->create(['slug' => 'test-custom-theme']);
        $customBlade = '<div class="admin-assigned-theme"><h1>Pernikahan {{ $couple->bride_name }} & {{ $couple->groom_name }}</h1></div>';

        $dir = resource_path('views/guest/templates/test-custom-theme');
        File::makeDirectory($dir, 0755, true);
        File::put("{$dir}/show.blade.php", $customBlade);

        $couple = Couple::factory()->create([
            'template_id' => $template->id,
            'slug' => 'ariel-dan-luna',
            'bride_name' => 'Luna',
            'groom_name' => 'Ariel',
            'is_active' => true,
        ]);

        $response = $this->get(route('invite.show', ['couple' => $couple->slug]));

        $response->assertOk();
        $response->assertSee('admin-assigned-theme');
        $response->assertSee('Pernikahan Luna & Ariel', false);
    }

    public function test_couple_cannot_access_theme_picker(): void
    {
        $coupleUser = User::factory()->couple()->create();
        $couple = Couple::factory()->create(['user_id' => $coupleUser->id]);

        // Accessing removed /theme route should return 404
        $response = $this->actingAs($coupleUser)->get("/{$couple->slug}/theme");
        $response->assertNotFound();
    }
}
