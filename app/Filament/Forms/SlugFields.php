<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugFields
{
    /**
     * A title field, and a slug field that follows it until the slug is edited by hand.
     *
     * @param  class-string<Model>  $model
     * @return array<TextInput>
     */
    public static function make(string $model): array
    {
        return [
            TextInput::make('title')
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                    if (($get('slug') ?? '') !== Str::slug($old ?? '')) {
                        return;
                    }

                    $set('slug', Str::slug($state ?? ''));
                })
                ->required()
                ->maxLength(255),
            TextInput::make('slug')
                ->unique($model, 'slug')
                ->required()
                ->maxLength(255),
        ];
    }
}
