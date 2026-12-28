<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\Concerns\PreviewsProject;
use App\Filament\Resources\Projects\ProjectJson;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Support\EditRecord;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EditProject extends EditRecord
{
    use PreviewsProject;

    protected static string $resource = ProjectResource::class;

    protected function formContent(): array
    {
        return [$this->getFormContentComponent(), $this->getRelationManagersContentComponent()];
    }

    public function getSubheading(): string
    {
        $project = $this->getRecord();

        return match (true) {
            ! $project->published => 'Draft. Only you can see it.',
            $project->section !== null => "Live on the homepage, under {$project->section->getLabel()}.",
            default => 'Live on the projects page.',
        };
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('openPage')
                ->label('Open page')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn (): string => route('projects.show', $this->getRecord()))
                ->openUrlInNewTab(),
            $this->fillFromJsonAction(),
            Action::make('downloadJson')
                ->label('Download as JSON')
                ->tooltip('The last saved version, without photos and links')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn (): StreamedResponse => response()->streamDownload(
                    fn () => print (ProjectJson::write($this->getRecord())),
                    "{$this->getRecord()->slug}.json",
                    ['Content-Type' => 'application/json'],
                )),
            DeleteAction::make(),
        ];
    }
}
