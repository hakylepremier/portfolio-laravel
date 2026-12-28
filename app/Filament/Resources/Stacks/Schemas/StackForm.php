<?php

namespace App\Filament\Resources\Stacks\Schemas;

use App\Filament\Forms\SlugFields;
use App\Models\Stack;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StackForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ...SlugFields::make(Stack::class),
                Select::make('kind_id')
                    ->relationship('kind', 'title')
                    ->required(),
                Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                TextInput::make('order')
                    ->numeric()
                    ->minValue(1)
                    ->default(1),
            ]);
    }
}
