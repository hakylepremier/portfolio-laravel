<?php

namespace App\Filament\Resources\Stages\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                ColorPicker::make('color'),
                TextInput::make('order')
                    ->numeric()
                    ->minValue(1)
                    ->default(1),
            ]);
    }
}
