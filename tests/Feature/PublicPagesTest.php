<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function project(string $title, array $attributes = []): Project
    {
        return Project::factory()->create([
            'title' => $title,
            'slug' => str($title)->slug(),
            'summary' => "Summary of {$title}",
            'description' => null,
            'content' => null,
            'published' => true,
            ...$attributes,
        ]);
    }

    public function test_home_shows_the_two_highest_ordered_published_projects(): void
    {
        $this->project('Alpha App', ['order' => 5]);
        $this->project('Bravo App', ['order' => 4]);
        $this->project('Charlie App', ['order' => 3]);
        $this->project('Secret App', ['order' => 9, 'published' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Alpha App', 'Bravo App'])
            ->assertDontSee('Charlie App')
            ->assertDontSee('Secret App');
    }

    public function test_projects_page_lists_published_projects_in_order(): void
    {
        $this->project('Alpha App', ['order' => 1]);
        $this->project('Bravo App', ['order' => 5]);
        $this->project('Secret App', ['order' => 9, 'published' => false]);

        $this->get('/projects')
            ->assertOk()
            ->assertSeeInOrder(['Bravo App', 'Alpha App'])
            ->assertDontSee('Secret App');
    }

    public function test_search_in_the_url_filters_projects(): void
    {
        $this->project('Alpha App');
        $this->project('Bravo App');

        $this->get('/projects?s=Bravo')->assertOk()->assertSee('Bravo App')->assertDontSee('Alpha App');
    }

    public function test_project_page_shows_its_details_and_rendered_markdown(): void
    {
        $project = $this->project('Alpha App', ['content' => "## Features\n\nSome **bold** text"]);

        $this->get('/projects/alpha-app')
            ->assertOk()
            ->assertSee('Alpha App')
            ->assertSee($project->category->title)
            ->assertSee('<h2>Features</h2>', false)
            ->assertSee('<strong>bold</strong>', false);
    }

    public function test_draft_projects_are_only_visible_to_the_admin(): void
    {
        $this->project('Secret App', ['published' => false]);

        $this->get('/projects/secret-app')->assertNotFound();
        $this->actingAs(User::factory()->create())->get('/projects/secret-app')->assertNotFound();

        Role::create(['name' => 'Super Admin']);
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'))->get('/projects/secret-app')->assertOk();
    }

    public function test_unknown_project_returns_not_found(): void
    {
        $this->get('/projects/does-not-exist')->assertNotFound();
    }

    public function test_home_can_be_switched_to_the_construction_page(): void
    {
        config(['app.under_construction' => true]);

        $this->get('/')->assertOk()->assertSee('Site Under Construction');
        $this->get('/under-construction')->assertOk()->assertSee('Site Under Construction');
    }

    public function test_mail_preview_is_not_public(): void
    {
        $this->get('/mail')->assertNotFound();
    }

    public function test_home_screen_icons_exist(): void
    {
        $this->get('/')->assertSee('site.webmanifest');

        $manifest = json_decode(file_get_contents(public_path('site.webmanifest')), true, flags: JSON_THROW_ON_ERROR);

        $this->assertNotEmpty($manifest['icons']);

        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path($icon['src']));
        }
    }
}
