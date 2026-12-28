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

    public function test_overview_shows_where_each_project_is(): void
    {
        $this->actingAs($this->admin());

        Project::factory()->create(['title' => 'Elsewhere App', 'published' => true]);
        Project::factory()->create(['title' => 'Side App', 'published' => true, 'section' => 'side']);
        Project::factory()->create(['title' => 'Low Work', 'published' => true, 'section' => 'main', 'order' => 1]);
        Project::factory()->create(['title' => 'High Work', 'published' => true, 'section' => 'main', 'order' => 2]);
        Project::factory()->create(['title' => 'Unfinished App', 'published' => false, 'section' => 'main']);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('4 live, 1 draft.')
            ->assertSeeInOrder(['High Work', 'Low Work', 'Side App', 'Elsewhere App', 'Unfinished App']);
    }

    public function test_pages_are_named_after_what_is_on_them(): void
    {
        $this->actingAs($this->admin());
        $project = Project::factory()->create(['title' => 'My App', 'published' => false]);
        $link = Link::factory()->create(['title' => null]);

        $this->get('/admin/link-types')->assertSee('Link types')->assertSee('The name a link gets when it has no title of its own.');
        $this->get('/admin/link-types/create')->assertSee('New link type');
        $this->get("/admin/projects/{$project->slug}/edit")->assertSee('My App')->assertSee('Draft. Only you can see it.');
        $this->get("/admin/links/{$link->getRouteKey()}/edit")->assertSee('Edit link');
    }

    public function test_the_panel_does_not_send_names_to_an_outside_service(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertDontSee('ui-avatars.com')->assertSee('favicon.svg');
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
