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
            'order' => 1,
            ...$attributes,
        ]);
    }

    public function test_home_shows_published_projects_in_their_section_in_order(): void
    {
        $this->project('Side App', ['order' => 9, 'section' => 'side']);
        $this->project('Bravo Work', ['order' => 4, 'section' => 'main', 'theme' => 'light']);
        $this->project('Alpha Work', ['order' => 5, 'section' => 'main']);
        $this->project('Elsewhere App', ['order' => 8]);
        $this->project('Secret App', ['order' => 9, 'section' => 'main', 'published' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Alpha Work', 'Bravo Work', "Web apps I've built on the side", 'Side App'], false)
            ->assertSee('band-light', false)
            ->assertDontSee('Elsewhere App')
            ->assertDontSee('Secret App');
    }

    public function test_home_only_links_to_work_that_has_something_to_read(): void
    {
        $this->project('Bare Work', ['section' => 'main', 'button_text' => 'Read about bare work']);
        $this->project('Full Work', ['section' => 'main', 'button_text' => 'Read about full work', 'content' => 'Words']);

        $this->get('/')
            ->assertSee('Read about full work')
            ->assertDontSee('Read about bare work')
            ->assertDontSee('/projects/bare-work');
    }

    public function test_home_shows_the_public_email_and_not_the_private_one(): void
    {
        config(['app.public_email' => 'hello@example.com', 'app.contact_email' => 'private@example.com']);

        $this->get('/')->assertSee('mailto:hello@example.com', false)->assertDontSee('private@example.com');
    }

    public function test_pages_have_their_own_title_and_description_for_sharing(): void
    {
        $this->project('Alpha App');

        $this->get('/projects/alpha-app')
            ->assertSee('<title>Alpha App | Humphrey Yeboah</title>', false)
            ->assertSee('<meta name="description" content="Summary of Alpha App">', false)
            ->assertSee('<meta property="og:title" content="Alpha App | Humphrey Yeboah">', false);
        $this->get('/projects')->assertSee('<title>Projects | Humphrey Yeboah</title>', false);

        $this->assertSame([1200, 630], array_slice(getimagesize(public_path('share.png')), 0, 2));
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
        $this->project('Alpha App', ['content' => "## Features\n\nSome **bold** text"]);

        $this->get('/projects/alpha-app')
            ->assertOk()
            ->assertSee('Alpha App')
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
    }

    public function test_leftover_pages_are_not_public(): void
    {
        $this->get('/mail')->assertNotFound();
        $this->get('/under-construction')->assertNotFound();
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
