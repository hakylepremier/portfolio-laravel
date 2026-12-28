<?php

namespace Tests\Feature;

use App\Filament\Blocks\CaseStudyBlocks;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CaseStudyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function project(string $title, array $attributes = []): Project
    {
        return Project::factory()->create([
            'title' => $title,
            'slug' => str($title)->slug(),
            'content' => null,
            'published' => true,
            ...$attributes,
        ]);
    }

    /**
     * One of every block.
     *
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    private function blocks(): array
    {
        return [
            ['type' => 'text', 'data' => ['heading' => 'What went wrong', 'body' => "Some **bold** text\n\n| A | B |\n|---|---|\n| 1 | 2 |"]],
            ['type' => 'bars', 'data' => ['caption' => 'Not to scale', 'items' => [
                ['label' => 'Before', 'value' => '9 hours', 'percent' => 100, 'highlight' => false],
                ['label' => 'After', 'value' => '1 hour', 'percent' => 11, 'highlight' => true],
            ]]],
            ['type' => 'timeline', 'data' => [
                'caption' => null,
                'segments' => [['label' => 'First half', 'dates' => 'Jan to Jun', 'size' => 1, 'highlight' => true]],
                'markers' => [['label' => 'Marker A', 'date' => '14 Mar', 'position' => 20]],
            ]],
            ['type' => 'steps', 'data' => ['caption' => null, 'items' => [['label' => 'Upload it', 'detail' => 'once', 'highlight' => false]]]],
            ['type' => 'drawing', 'data' => ['name' => 'report-batch', 'caption' => 'Twelve reports']],
            ['type' => 'note', 'data' => ['body' => 'Everything here is made up.']],
        ];
    }

    public function test_every_block_shows_on_the_project_page(): void
    {
        $this->project('Alpha', ['blocks' => $this->blocks(), 'content' => 'Old text']);

        $this->get('/projects/alpha')
            ->assertOk()
            ->assertSeeInOrder(['What went wrong</h2>', '<strong>bold</strong>', '<table>', '9 hours', 'Not to scale', 'Marker A', 'First half', 'Upload it', 'Twelve reports', 'Everything here is made up.'], false)
            ->assertDontSee('Old text');
    }

    public function test_every_drawing_renders_on_the_homepage_and_project_page(): void
    {
        $this->assertNotEmpty(CaseStudyBlocks::drawings());

        foreach (array_keys(CaseStudyBlocks::drawings()) as $name) {
            $block = ['type' => 'drawing', 'data' => ['name' => $name, 'caption' => "Caption of {$name}"]];
            $this->project("Project {$name}", ['section' => 'main', 'cover' => [$block], 'blocks' => [$block]]);

            $this->get("/projects/project-{$name}")->assertOk()->assertSee("Caption of {$name}");
            $this->get('/')->assertOk()->assertSee("Caption of {$name}");
        }
    }

    public function test_unknown_blocks_and_drawings_are_skipped(): void
    {
        $this->project('Alpha', ['blocks' => [
            ['type' => 'gone', 'data' => []],
            ['type' => 'drawing', 'data' => ['name' => '../construction', 'caption' => 'Should not show']],
        ]]);

        $this->get('/projects/alpha')->assertOk()->assertDontSee('Should not show');
    }

    public function test_a_text_block_without_a_heading_continues_the_part_above(): void
    {
        $text = fn (?string $heading) => ['type' => 'text', 'data' => ['heading' => $heading, 'body' => 'Words']];
        $project = $this->project('Alpha', ['blocks' => [$text(null), $text('One'), $text(null), $text('Two')]]);

        $this->assertSame([null, 'One', 'Two'], $project->parts()->pluck('heading')->all());
        $this->assertSame([1, 2, 1], $project->parts()->map(fn ($part) => count($part['blocks']))->all());
    }

    public function test_read_next_goes_through_the_main_work_and_starts_again(): void
    {
        $first = $this->project('First', ['section' => 'main', 'order' => 3, 'content' => 'x']);
        $this->project('Nothing to read', ['section' => 'main', 'order' => 2]);
        $this->project('Draft', ['section' => 'main', 'order' => 2, 'content' => 'x', 'published' => false]);
        $last = $this->project('Last', ['section' => 'main', 'order' => 1, 'content' => 'x']);
        $side = $this->project('Side', ['section' => 'side', 'content' => 'x']);

        $this->assertTrue($first->next()->is($last));
        $this->assertTrue($last->next()->is($first));
        $this->assertNull($side->next());
        $this->assertNull($this->project('Elsewhere', ['content' => 'x'])->next());
        $this->get('/projects/first')->assertSeeInOrder(['Read next', 'Last']);
    }

    public function test_everything_can_be_edited_in_the_admin(): void
    {
        Role::create(['name' => 'Super Admin']);
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
        $project = $this->project('Alpha');

        Livewire::test(EditProject::class, ['record' => $project->slug])
            ->fillForm([
                'section' => 'main',
                'theme' => 'blue',
                'button_text' => 'Read how it works',
                'cover' => [$this->blocks()[1]],
                'blocks' => $this->blocks(),
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $project->refresh();
        $this->assertSame(['text', 'bars', 'timeline', 'steps', 'drawing', 'note'], array_column($project->blocks, 'type'));
        $this->get('/')->assertSee('band-blue', false)->assertSee('9 hours')->assertSee('Read how it works');
        $this->get('/projects/alpha')->assertOk()->assertSee('9 hours');
    }
}
