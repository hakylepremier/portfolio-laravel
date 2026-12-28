<?php

namespace Tests\Feature;

use App\Filament\Blocks\CaseStudyBlocks;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\Projects\ProjectJson;
use App\Models\Category;
use App\Models\Project;
use App\Models\Stack;
use App\Models\Stage;
use App\Models\Type;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Forms\Components\Builder\Block;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use ReflectionMethod;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
use ZipArchive;

class ProjectJsonTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'Super Admin']);
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
        Storage::fake('public');
    }

    /**
     * A project that uses every field and every block.
     *
     * @return array<string, mixed>
     */
    private function project(): array
    {
        return [
            'title' => 'From a file',
            'slug' => 'from-a-file',
            'summary' => 'A summary',
            'description' => 'A description',
            'published' => false,
            'order' => 7,
            'section' => 'main',
            'theme' => 'blue',
            'button_text' => 'Read it',
            'content' => null,
            'stage' => Stage::factory()->create()->name,
            'category' => Category::factory()->create()->title,
            'types' => [Type::factory()->create()->title],
            'stacks' => [Stack::factory()->create()->title, Stack::factory()->create()->title],
            'cover' => [['type' => 'drawing', 'name' => 'report-batch', 'caption' => 'A caption']],
            'blocks' => [
                ['type' => 'text', 'heading' => 'A heading', 'body' => 'Some **words**'],
                ['type' => 'bars', 'items' => [['label' => 'Before', 'value' => '9 hours', 'percent' => 100, 'highlight' => false]], 'caption' => null],
                ['type' => 'timeline', 'segments' => [['label' => 'First half', 'dates' => 'Jan to Jun', 'size' => 1, 'highlight' => true]], 'markers' => [['label' => 'Marker A', 'date' => '14 Mar', 'position' => 20]], 'caption' => null],
                ['type' => 'steps', 'items' => [['label' => 'Upload it', 'detail' => 'once', 'highlight' => false]], 'caption' => null],
                ['type' => 'note', 'body' => 'All made up.'],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>|string  $file
     */
    private function fill(Testable $page, array|string $file): Testable
    {
        $json = is_string($file) ? $file : json_encode($file);

        return $page->callAction('fillFromJson', ['file' => UploadedFile::fake()->createWithContent('project.json', $json)]);
    }

    /**
     * @param  array<string, mixed>|string  $file
     * @return list<string>
     */
    private function mistakes(array|string $file): array
    {
        try {
            ProjectJson::read(is_string($file) ? $file : json_encode($file));
        } catch (ValidationException $exception) {
            return $exception->validator->errors()->all();
        }

        return [];
    }

    public function test_a_new_project_is_filled_in_previewed_and_only_then_saved(): void
    {
        $file = $this->project();
        $page = $this->fill(Livewire::test(CreateProject::class), $file)->assertHasNoActionErrors()->assertNotified('Filled in, not saved yet');

        $this->assertDatabaseCount(Project::class, 0);

        $this->get('/preview/projects/new')->assertNotFound();
        $page->call('preparePreview')->assertReturned(['project' => '/preview/projects/new', 'homepage' => '/preview/homepage/new']);
        $this->get('/preview/projects/new')->assertOk()->assertSeeInOrder(['From a file', $file['stacks'][0], 'A heading', '9 hours', 'Marker A', 'Upload it', 'All made up.']);
        $this->get('/preview/homepage/new')->assertOk()->assertSee('band-blue', false)->assertSee('A caption')->assertSee('Read it');
        $this->assertDatabaseCount(Project::class, 0);

        $page->call('create')->assertHasNoFormErrors();
        $this->assertEquals($file, json_decode(ProjectJson::write(Project::sole()), true));
    }

    public function test_an_existing_project_only_changes_where_the_file_says_so(): void
    {
        $project = Project::factory()->create(['title' => 'Old title', 'summary' => 'Old summary', 'section' => 'main', 'published' => true]);
        $project->stacks()->attach($old = Stack::factory()->create());
        $new = Stack::factory()->create();

        $page = $this->fill(Livewire::test(EditProject::class, ['record' => $project->slug]), ['title' => 'New title', 'stacks' => [mb_strtoupper($new->title)]]);
        $page->call('preparePreview');

        $this->get("/preview/projects/{$project->id}")->assertOk()->assertSee('New title')->assertSee($new->title)->assertDontSee($old->title);
        $this->assertSame('Old title', $project->refresh()->title);

        $page->call('save')->assertHasNoFormErrors();
        $project->refresh();
        $this->assertSame(['New title', 'Old summary', true], [$project->title, $project->summary, $project->published]);
        $this->assertSame([$new->id], $project->stacks->pluck('id')->all());
    }

    public function test_a_new_project_from_a_file_starts_as_a_draft(): void
    {
        $this->fill(Livewire::test(CreateProject::class)->assertSchemaStateSet(['published' => true], 'form'), ['title' => 'A'])
            ->assertSchemaStateSet(['title' => 'A', 'published' => false], 'form');
    }

    public function test_a_file_with_mistakes_does_not_change_the_form(): void
    {
        $page = $this->fill(Livewire::test(CreateProject::class)->fillForm(['title' => 'Mine']), ['title' => 'Theirs', 'sumary' => 'x']);

        $page->assertNotified('The form was not changed')->assertSchemaStateSet(['title' => 'Mine'], 'form');
    }

    public function test_mistakes_are_explained(): void
    {
        $this->assertStringStartsWith('This is not valid JSON', $this->mistakes('{"title": ')[0]);
        $this->assertSame(['The file should hold one project, between { and }.'], $this->mistakes([['title' => 'A']]));
        $this->assertSame(['There is no field called sumary.'], $this->mistakes(['title' => 'A', 'sumary' => 'x']));
        $this->assertSame(['The theme should be one of: dark, light, blue.'], $this->mistakes(['theme' => 'green']));
        $this->assertStringStartsWith('block 2: the type should be one of text, drawing', $this->mistakes(['blocks' => [['type' => 'text', 'body' => 'x'], ['type' => 'chart']]])[0]);
        $this->assertSame(
            ['block 1 (bars): There is no field called items.0.color.', 'block 1 (bars): The items.0.percent field must be between 0 and 100.'],
            $this->mistakes(['blocks' => [['type' => 'bars', 'items' => [['label' => 'A', 'value' => 'B', 'percent' => 150, 'color' => 'red']]]]]),
        );
        $this->assertStringStartsWith('cover (drawing): The name should be one of', $this->mistakes(['cover' => [['type' => 'drawing', 'name' => '../construction']]])[0]);
        $this->assertStringStartsWith('cover: the type should be one of drawing', $this->mistakes(['cover' => [['type' => 'text', 'body' => 'x']]])[0]);
        $this->assertSame(['blocks: only one note is allowed.'], $this->mistakes(['blocks' => array_fill(0, 2, ['type' => 'note', 'body' => 'x'])]));
        $this->assertNotEmpty($this->mistakes(['blocks' => 'text']));
        $this->assertNotEmpty($this->mistakes(['stacks' => [['PHP']]]));
        $this->assertNotEmpty($this->mistakes(['blocks' => [['type' => 'steps', 'items' => 'one']]]));
    }

    public function test_unknown_names_and_missing_pictures_are_left_for_the_admin(): void
    {
        [$data, $notes] = ProjectJson::read(json_encode([
            'stage' => 'Nowhere',
            'stacks' => ['Cobol'],
            'blocks' => [['type' => 'picture', 'file' => 'case-studies/gone.png', 'alt' => 'A chart']],
        ]));

        $this->assertArrayNotHasKey('stage_id', $data);
        $this->assertSame([], $data['stacks']);
        $this->assertNull($data['blocks'][0]['data']['file']);
        $this->assertSame([
            'Not in the admin yet, so not filled in under stage: Nowhere.',
            'Not in the admin yet, so not filled in under stacks: Cobol.',
            'Upload the picture for block 1 by hand.',
        ], $notes);
        $this->assertDatabaseCount(Stack::class, 0);
    }

    public function test_a_file_can_use_every_block_and_field_in_the_admin(): void
    {
        $rules = (new ReflectionMethod(ProjectJson::class, 'blockRules'))->invoke(null);
        $page = Livewire::test(CreateProject::class)->instance();

        foreach (CaseStudyBlocks::body() as $block) {
            /** @var Block $block */
            $fields = collect($rules[$block->getName()] ?? [])->keys()->reject(fn (string $key): bool => str_contains($key, '.'));
            $inAdmin = collect($block->container($page->form)->getChildSchema()->getFlatFields(withHidden: true))->keys()->reject(fn (string $key): bool => str_contains($key, '.'));

            $this->assertSame($inAdmin->sort()->values()->all(), $fields->sort()->values()->all(), $block->getName());
        }
    }

    public function test_a_project_can_be_downloaded(): void
    {
        $project = Project::factory()->create(['slug' => 'alpha']);

        Livewire::test(EditProject::class, ['record' => 'alpha'])
            ->callAction('downloadJson')
            ->assertFileDownloaded('alpha.json', ProjectJson::write($project->fresh()));
    }

    public function test_selected_projects_can_be_downloaded_as_a_zip(): void
    {
        [$alpha, $beta] = [Project::factory()->create(['slug' => 'alpha']), Project::factory()->create(['slug' => 'beta'])];
        Project::factory()->create(['slug' => 'not-selected']);

        $page = Livewire::test(ListProjects::class)
            ->selectTableRecords([$alpha, $beta])
            ->callAction(TestAction::make('downloadJson')->table()->bulk())
            ->assertFileDownloaded('projects-'.now()->format('Y-m-d').'.zip');

        $path = tempnam(sys_get_temp_dir(), 'test');
        file_put_contents($path, base64_decode($page->effects['download']['content']));
        $zip = new ZipArchive;
        $zip->open($path);

        $this->assertSame(2, $zip->numFiles);
        $this->assertSame(ProjectJson::write($alpha->fresh()), $zip->getFromName('alpha.json'));
        $this->assertSame(ProjectJson::write($beta->fresh()), $zip->getFromName('beta.json'));

        $zip->close();
        unlink($path);
    }
}
