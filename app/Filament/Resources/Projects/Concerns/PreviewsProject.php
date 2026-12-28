<?php

namespace App\Filament\Resources\Projects\Concerns;

use App\Filament\Resources\Projects\ProjectJson;
use App\Http\Controllers\PreviewController;
use App\Models\Project;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Renderless;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * A preview of what is in the form, and a button that fills the form from a file. Neither saves the project.
 */
trait PreviewsProject
{
    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make()
                ->contained(false)
                ->tabs([
                    Tab::make('Edit')
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->schema($this->formContent()),
                    Tab::make('Preview')
                        ->icon(Heroicon::OutlinedEye)
                        ->schema([View::make('filament.project-preview')]),
                ]),
        ]);
    }

    /**
     * @return array<Component>
     */
    protected function formContent(): array
    {
        return [$this->getFormContentComponent()];
    }

    /**
     * Keep what is in the form for the preview pages, outside the database.
     *
     * @return array{project: string, homepage: string} the addresses of the pages
     */
    #[Renderless]
    public function preparePreview(): array
    {
        $fields = Arr::except($this->form->getStateSnapshot(), ['photo', 'types', 'stacks']);
        $project = isset($this->record) ? $this->getRecord() : null;

        return PreviewController::keep([
            'id' => $project?->getKey(),
            'fields' => $fields,
            'stacks' => array_values($this->data['stacks'] ?? []),
        ]);
    }

    protected function fillFromJsonAction(): Action
    {
        return Action::make('fillFromJson')
            ->label('Fill from JSON')
            ->icon(Heroicon::OutlinedArrowUpTray)
            ->color('gray')
            ->modalDescription('Puts the file into the form so you can check it. Nothing is saved until you save the project.')
            ->modalSubmitActionLabel('Fill the form')
            ->schema([
                FileUpload::make('file')
                    ->hiddenLabel()
                    ->storeFiles(false)
                    ->maxSize(1024)
                    ->required(),
            ])
            ->action(function (array $data, Action $action): void {
                /** @var TemporaryUploadedFile $file */
                $file = $data['file'];

                try {
                    [$fields, $notes] = ProjectJson::read($file->get());
                } catch (ValidationException $exception) {
                    Notification::make()->danger()->persistent()
                        ->title('The form was not changed')
                        ->body(self::list($exception->validator->errors()->all()))
                        ->send();
                    $action->halt();
                }

                $this->fillWith($fields);

                Notification::make()->success()->persistent()
                    ->title('Filled in, not saved yet')
                    ->body(self::list($notes))
                    ->send();
            });
    }

    /**
     * @param  array<string, mixed>  $fields
     */
    private function fillWith(array $fields): void
    {
        // A new project starts as a draft unless the file says otherwise.
        $fields += isset($this->record) ? [] : ['published' => false];

        $this->form->fillPartially($fields, array_keys($fields));

        // Filament has just loaded these from the database again.
        foreach (Arr::only($fields, ['types', 'stacks']) as $field => $ids) {
            $this->data[$field] = $ids;
        }
    }

    /**
     * @param  list<string>  $lines
     */
    private static function list(array $lines): HtmlString
    {
        return new HtmlString(implode('<br>', array_map(e(...), $lines)));
    }
}
