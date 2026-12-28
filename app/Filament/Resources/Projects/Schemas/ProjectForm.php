<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\HomepageSection;
use App\Enums\Theme;
use App\Filament\Blocks\CaseStudyBlocks;
use App\Filament\Forms\SlugFields;
use App\Filament\Resources\Categories\Schemas\CategoryForm;
use App\Filament\Resources\Stacks\Schemas\StackForm;
use App\Filament\Resources\Types\Schemas\TypeForm;
use App\Models\Project;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    private const string IS_MAIN_WORK = "\$get('section') === 'main'";

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ...SlugFields::make(Project::class),
                FileUpload::make('photo')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('projects')
                    ->multiple(),
                Textarea::make('summary')
                    ->required()
                    ->helperText('Shown on the homepage, on the projects page and when the page is shared.')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->helperText("Opens the project's own page. The summary is used when this is empty.")
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Toggle::make('published')
                    ->default(true)
                    ->required(),
                TextInput::make('order')
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->helperText('Highest first'),
                Select::make('section')
                    ->label('Homepage section')
                    ->options(HomepageSection::class)
                    ->placeholder('Not on the homepage')
                    ->native(false),
                Select::make('theme')
                    ->label('Homepage background')
                    ->options(Theme::class)
                    ->default(Theme::Dark)
                    ->selectablePlaceholder(false)
                    ->required()
                    ->visibleJs(self::IS_MAIN_WORK),
                TextInput::make('button_text')
                    ->label('Homepage button')
                    ->placeholder('Read more')
                    ->maxLength(255)
                    ->visibleJs(self::IS_MAIN_WORK),
                Select::make('stage_id')
                    ->relationship('stage', 'name')
                    ->preload()
                    ->searchable()
                    ->required(),
                Select::make('category_id')
                    ->relationship('category', 'title')
                    ->searchable()
                    ->preload()
                    ->createOptionForm(fn (Schema $schema): Schema => CategoryForm::configure($schema))
                    ->required(),
                Select::make('types')
                    ->multiple()
                    ->relationship('types', 'title')
                    ->searchable()
                    ->preload()
                    ->createOptionForm(fn (Schema $schema): Schema => TypeForm::configure($schema)),
                Select::make('stacks')
                    ->multiple()
                    ->relationship('stacks', 'title')
                    ->searchable()
                    ->preload()
                    ->createOptionForm(fn (Schema $schema): Schema => StackForm::configure($schema)),
                Builder::make('cover')
                    ->label('Homepage visual')
                    ->blocks(CaseStudyBlocks::visuals())
                    ->maxItems(1)
                    ->columnSpanFull()
                    ->visibleJs(self::IS_MAIN_WORK),
                Builder::make('blocks')
                    ->label('Case study')
                    ->blocks(CaseStudyBlocks::body())
                    ->blockNumbers(false)
                    ->collapsible()
                    ->cloneable()
                    ->columnSpanFull(),
                MarkdownEditor::make('content')
                    ->helperText('Only shown when the case study above is empty.')
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('attachments')
                    ->columnSpanFull(),
            ]);
    }
}
