<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::create(['name' => 'Super Admin']);

        return User::factory()->create()->assignRole('Super Admin');
    }

    public static function resources(): array
    {
        return array_map(fn ($slug) => [$slug], [
            'categories' => 'categories',
            'kinds' => 'kinds',
            'links' => 'links',
            'link-types' => 'link-types',
            'projects' => 'projects',
            'stacks' => 'stacks',
            'stages' => 'stages',
            'types' => 'types',
        ]);
    }

    #[DataProvider('resources')]
    public function test_admin_can_open_list_and_create_pages(string $slug): void
    {
        $this->actingAs($this->admin());

        $this->get("/admin/{$slug}")->assertOk();
        $this->get("/admin/{$slug}/create")->assertOk();
    }

    public function test_admin_can_open_a_project_with_links(): void
    {
        $this->actingAs($this->admin());

        $project = Project::factory()->has(Link::factory())->create();

        $this->get("/admin/projects/{$project->slug}/edit")->assertOk()->assertSee($project->title);
    }

    public function test_admin_can_open_the_profile_page(): void
    {
        $this->actingAs($this->admin())->get('/admin/profile')->assertOk();
    }

    public function test_guests_are_sent_to_login_and_non_admins_are_refused(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();

        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }
}
