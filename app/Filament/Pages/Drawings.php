<?php

namespace App\Filament\Pages;

use App\Enums\Theme;
use App\Filament\Blocks\CaseStudyBlocks;
use App\Models\Project;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Every custom drawing, working as it does on the website.
 */
class Drawings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaintBrush;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 3;

    protected ?string $subheading = 'Every custom drawing, working as it does on the site.';

    protected string $view = 'filament.pages.drawings';

    /**
     * The background each drawing is shown on.
     *
     * @var array<string, string>
     */
    public array $themes = [];

    /**
     * Start each drawing on the background it is used on.
     */
    public function mount(): void
    {
        $projects = Project::all(['id', 'title', 'theme', 'cover', 'blocks']);

        foreach (array_keys(CaseStudyBlocks::drawings()) as $name) {
            $cover = $projects->first(fn (Project $project): bool => $this->uses($project->cover, $name));
            $page = $projects->first(fn (Project $project): bool => $this->uses($project->blocks, $name));

            $this->themes[$name] = ($cover->theme ?? ($page ? Theme::Light : Theme::Dark))->value;
        }
    }

    public function show(string $name, string $theme): void
    {
        if (isset($this->themes[$name]) && Theme::tryFrom($theme)) {
            $this->themes[$name] = $theme;
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $projects = Project::all(['id', 'title', 'cover', 'blocks']);

        return [
            'drawings' => collect(CaseStudyBlocks::drawings())->map(fn (string $label, string $name): array => [
                'label' => $label,
                'usedIn' => $projects
                    ->filter(fn (Project $project): bool => $this->uses($project->cover, $name) || $this->uses($project->blocks, $name))
                    ->pluck('title')
                    ->join(', '),
            ]),
        ];
    }

    /**
     * @param  list<array{type: string, data: array<string, mixed>}>|null  $blocks
     */
    private function uses(?array $blocks, string $name): bool
    {
        return collect($blocks)->contains(fn (array $block): bool => $block['type'] === 'drawing' && ($block['data']['name'] ?? null) === $name);
    }
}
