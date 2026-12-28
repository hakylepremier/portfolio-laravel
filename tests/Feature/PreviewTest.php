<?php

namespace Tests\Feature;

use App\Filament\Blocks\CaseStudyBlocks;
use App\Filament\Pages\Drawings;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PreviewTest extends TestCase
{
    use RefreshDatabase;

    private function actAsAdmin(): void
    {
        Role::create(['name' => 'Super Admin']);
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
    }

    /**
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    private function drawing(string $name): array
    {
        return [['type' => 'drawing', 'data' => ['name' => $name, 'caption' => null]]];
    }

    public function test_previews_are_hidden_from_everyone_except_the_admin(): void
    {
        $urls = ['/preview/drawings/model-bars', '/preview/projects/new', '/preview/homepage/new'];

        foreach ($urls as $url) {
            $this->get($url)->assertNotFound();
        }

        $this->actingAs(User::factory()->create());

        foreach ($urls as $url) {
            $this->get($url)->assertNotFound();
        }

        $this->actAsAdmin();
        $this->get($urls[0].'?theme=blue')->assertOk()->assertSee('band-blue', false);
        Livewire::test(CreateProject::class)->fillForm(['title' => 'Unsaved'])->call('preparePreview');
        $this->get($urls[1])->assertOk()->assertSee('Unsaved');

        // Another admin doesn't see it.
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
        $this->get($urls[1])->assertNotFound();
        $this->get('/preview/drawings/unknown')->assertNotFound();
    }

    public function test_homepage_preview_works_for_every_section(): void
    {
        $this->actAsAdmin();

        foreach (['main' => 'band-dark', 'side' => 'band-light', '' => "isn't on the homepage"] as $section => $expected) {
            $project = Project::factory()->create(['section' => $section ?: null]);

            Livewire::test(EditProject::class, ['record' => $project->slug])->call('preparePreview');
            $this->get("/preview/homepage/{$project->id}")->assertOk()->assertSee($expected, false);
        }
    }

    public function test_drawings_page_shows_every_drawing_on_the_background_it_is_used_on(): void
    {
        $this->actAsAdmin();
        Project::factory()->create(['title' => 'Blue Project', 'theme' => 'blue', 'cover' => $this->drawing('model-bars'), 'blocks' => $this->drawing('report-batch')]);

        $this->get('/admin/drawings')->assertOk();

        $page = Livewire::test(Drawings::class)
            ->assertSee('Used in Blue Project')
            ->assertSee('/preview/drawings/model-bars?theme=blue', false)
            ->assertSee('/preview/drawings/report-batch?theme=light', false)
            ->call('show', 'model-bars', 'dark')
            ->assertSee('/preview/drawings/model-bars?theme=dark', false);

        foreach (CaseStudyBlocks::drawings() as $name => $label) {
            $page->assertSee($label)->assertSee("/preview/drawings/{$name}?", false);
        }
    }

    public function test_edit_page_links_to_the_project_and_previews_it_and_its_drawings(): void
    {
        $this->actAsAdmin();
        $project = Project::factory()->create(['section' => 'main', 'theme' => 'blue', 'cover' => $this->drawing('model-bars'), 'blocks' => $this->drawing('report-batch')]);

        Livewire::test(EditProject::class, ['record' => $project->slug])
            ->assertActionHasUrl('openPage', route('projects.show', $project))
            ->assertSee('/preview/drawings/model-bars?theme=blue', false)
            ->assertSee('/preview/drawings/report-batch?theme=light', false);
    }
}
