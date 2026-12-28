<?php

namespace Tests\Feature;

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\Projects\RelationManagers\LinksRelationManager;
use App\Models\Category;
use App\Models\Link;
use App\Models\LinkType;
use App\Models\Project;
use App\Models\Stack;
use App\Models\Stage;
use App\Models\Type;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProjectAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'Super Admin']);
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));
        Storage::fake('public');
    }

    public function test_a_project_can_be_created_with_a_photo_types_and_stacks(): void
    {
        $type = Type::factory()->create();
        $stack = Stack::factory()->create();

        Livewire::test(CreateProject::class)
            ->fillForm(['title' => 'My New App'])
            ->assertSchemaStateSet(['slug' => 'my-new-app'])
            ->fillForm([
                'summary' => 'A summary',
                'stage_id' => Stage::factory()->create()->id,
                'category_id' => Category::factory()->create()->id,
                'types' => [$type->id],
                'stacks' => [$stack->id],
                'photo' => [UploadedFile::fake()->image('shot.png')],
                'content' => '# Hello',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $project = Project::firstWhere('slug', 'my-new-app');

        $this->assertTrue($project->published);
        $this->assertTrue($project->types->contains($type));
        $this->assertTrue($project->stacks->contains($stack));
        $this->assertStringStartsWith('projects/', $project->photo[0]);
        Storage::disk('public')->assertExists($project->photo[0]);
    }

    public function test_required_fields_and_duplicate_slugs_are_rejected(): void
    {
        Project::factory()->create(['slug' => 'taken']);

        Livewire::test(CreateProject::class)
            ->fillForm(['title' => null, 'slug' => 'taken', 'summary' => null])
            ->call('create')
            ->assertHasFormErrors(['title' => 'required', 'slug' => 'unique', 'summary' => 'required', 'stage_id' => 'required', 'category_id' => 'required']);
    }

    public function test_a_project_can_be_edited_and_keep_its_own_slug(): void
    {
        $project = Project::factory()->create();

        Livewire::test(EditProject::class, ['record' => $project->slug])
            ->fillForm(['summary' => 'Changed'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Changed', $project->refresh()->summary);
    }

    public function test_quick_added_categories_are_checked_against_categories(): void
    {
        Project::factory()->create(['slug' => 'only-a-project']);
        Category::factory()->create(['slug' => 'existing-category']);
        $action = TestAction::make('createOption')->schemaComponent('category_id');

        Livewire::test(CreateProject::class)
            ->callAction($action, ['title' => 'Only a project', 'slug' => 'only-a-project'])
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas(Category::class, ['slug' => 'only-a-project']);

        Livewire::test(CreateProject::class)
            ->callAction($action, ['title' => 'Existing', 'slug' => 'existing-category'])
            ->assertHasFormErrors(['slug' => 'unique']);
    }

    public function test_an_edited_slug_is_not_overwritten_by_the_title(): void
    {
        Livewire::test(CreateCategory::class)
            ->fillForm(['title' => 'First', 'slug' => 'custom'])
            ->fillForm(['title' => 'Second'])
            ->assertSchemaStateSet(['slug' => 'custom']);
    }

    public function test_projects_can_be_filtered_by_published(): void
    {
        $live = Project::factory()->create(['published' => true]);
        $draft = Project::factory()->create(['published' => false]);

        Livewire::test(ListProjects::class)
            ->assertCanSeeTableRecords([$live, $draft])
            ->filterTable('published', true)
            ->assertCanSeeTableRecords([$live])
            ->assertCanNotSeeTableRecords([$draft]);
    }

    public function test_links_can_be_added_to_a_project(): void
    {
        $project = Project::factory()->has(Link::factory())->create();

        Livewire::test(LinksRelationManager::class, ['ownerRecord' => $project, 'pageClass' => EditProject::class])
            ->assertCanSeeTableRecords($project->links)
            ->callAction(TestAction::make('create')->table(), [
                'link_type_id' => LinkType::factory()->create()->id,
                'url' => 'https://example.com/new',
            ])
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Link::class, ['project_id' => $project->id, 'url' => 'https://example.com/new', 'order' => 1]);
    }

    public function test_replaced_and_deleted_photos_are_removed_from_storage(): void
    {
        foreach (['old', 'kept', 'new'] as $name) {
            Storage::disk('public')->put("projects/{$name}.png", 'x');
        }
        $project = Project::factory()->create(['photo' => ['projects/old.png', 'projects/kept.png']]);

        $project->update(['photo' => ['projects/kept.png', 'projects/new.png']]);
        Storage::disk('public')->assertMissing('projects/old.png');
        Storage::disk('public')->assertExists(['projects/kept.png', 'projects/new.png']);

        $project->update(['summary' => 'Photos untouched']);
        Storage::disk('public')->assertExists('projects/kept.png');

        $project->delete();
        Storage::disk('public')->assertMissing(['projects/kept.png', 'projects/new.png']);
    }
}
