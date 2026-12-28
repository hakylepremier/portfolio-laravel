<?php

namespace App\Filament\Resources\Kinds\Schemas;

use App\Filament\Forms\SlugFields;
use App\Models\Kind;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KindForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ...SlugFields::make(Kind::class),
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
