<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Support\EditRecord;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class EditProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make()
                ->contained(false)
                ->tabs([
                    Tab::make('Edit')
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->schema([
                            $this->getFormContentComponent(),
                            $this->getRelationManagersContentComponent(),
                        ]),
                    Tab::make('Preview')
                        ->icon(Heroicon::OutlinedEye)
                        ->schema([
                            View::make('filament.project-preview')
                                ->viewData(fn (): array => ['record' => $this->getRecord()]),
                        ]),
                ]),
        ]);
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
            DeleteAction::make(),
        ];
    }
}
