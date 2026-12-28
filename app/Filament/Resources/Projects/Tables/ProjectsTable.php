<?php

namespace App\Filament\Resources\Projects\Tables;

use App\Filament\Resources\Projects\ProjectJson;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('order')
                    ->sortable(),
                TextColumn::make('section')
                    ->label('Homepage')
                    ->placeholder('No'),
                TextColumn::make('category.title'),
                IconColumn::make('published')
                    ->boolean(),
                TextColumn::make('stage.name'),
                ImageColumn::make('photo')
                    ->disk('public')
                    ->visibility('public'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('order', 'desc')
            ->filters([
                SelectFilter::make('stage')
                    ->relationship('stage', 'name'),
                SelectFilter::make('category')
                    ->relationship('category', 'title'),
                SelectFilter::make('type')
                    ->relationship('types', 'title'),
                TernaryFilter::make('published')
                    ->placeholder('All'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('downloadJson')
                        ->label('Download as JSON')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->color('gray')
                        ->action(fn (Collection $records): StreamedResponse => response()->streamDownload(
                            fn () => print (ProjectJson::zip($records)),
                            'projects-'.now()->format('Y-m-d').'.zip',
                            ['Content-Type' => 'application/zip'],
                        ))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
