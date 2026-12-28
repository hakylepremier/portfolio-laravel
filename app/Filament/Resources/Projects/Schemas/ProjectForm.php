<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Filament\Forms\SlugFields;
use App\Filament\Resources\Categories\Schemas\CategoryForm;
use App\Filament\Resources\Stacks\Schemas\StackForm;
use App\Filament\Resources\Types\Schemas\TypeForm;
use App\Models\Project;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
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
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Toggle::make('published')
                    ->default(true)
                    ->required(),
                TextInput::make('order')
                    ->numeric()
                    ->minValue(1)
                    ->default(1),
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
                MarkdownEditor::make('content')
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('attachments')
                    ->columnSpanFull(),
            ]);
    }
}
