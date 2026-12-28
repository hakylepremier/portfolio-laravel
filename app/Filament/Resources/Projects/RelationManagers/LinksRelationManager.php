<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LinksRelationManager extends RelationManager
{
    protected static string $relationship = 'links';

    private const ORDER_HINT = 'Links with an order of 10 or above also appear on the homepage, if the project does.';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('link_type_id')
                    ->relationship('link_type', 'title')
                    ->required(),
                TextInput::make('title')
                    ->maxLength(255),
                TextInput::make('url')
                    ->required()
                    ->maxLength(255),
                TextInput::make('order')
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->hintIcon(Heroicon::QuestionMarkCircle, tooltip: self::ORDER_HINT),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('url')
            ->columns([
                TextColumn::make('link_type.title'),
                TextColumn::make('order')
                    ->sortable()
                    ->tooltip(self::ORDER_HINT),
                TextColumn::make('url'),
                TextColumn::make('title'),
                TextColumn::make('updated_at')
                    ->dateTime(),
                TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->defaultSort('order', 'desc')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
