<?php

namespace App\Filament\Pages;

use App\Enums\HomepageSection;
use App\Models\Project;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as FilamentDashboard;
use Filament\Support\Icons\Heroicon;

/**
 * What visitors see right now, and what is still a draft.
 */
class Dashboard extends FilamentDashboard
{
    protected static ?string $title = "What's on the site";

    protected static ?string $navigationLabel = 'Overview';

    protected string $view = 'filament.pages.dashboard';

    public function getSubheading(): string
    {
        $live = Project::where('published', true)->count();
        $drafts = Project::where('published', false)->count();

        return "{$live} live, ".($drafts === 1 ? '1 draft' : "{$drafts} drafts").'.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('openSite')
                ->label('Open the site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('home'))
                ->openUrlInNewTab(),
            Action::make('newProject')
                ->label('New project')
                ->url(route('filament.admin.resources.projects.create')),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $live = Project::published()->get();

        return [
            'groups' => [
                ['Main work', 'Full-width sections on the homepage, top to bottom', $live->where('section', HomepageSection::Main)],
                ['Side projects', 'Listed further down the homepage', $live->where('section', HomepageSection::Side)],
                ['Projects page only', 'Not on the homepage', $live->whereNull('section')],
                ['Drafts', 'Only you can see these', Project::where('published', false)->latest('updated_at')->get()],
            ],
        ];
    }
}
