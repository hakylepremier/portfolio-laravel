<?php

namespace App\Filament\Support;

use Filament\Resources\Pages\ListRecords as FilamentListRecords;

abstract class ListRecords extends FilamentListRecords
{
    public function getTitle(): string
    {
        return ucfirst(static::getResource()::getPluralModelLabel());
    }

    public function getSubheading(): ?string
    {
        return static::getResource()::getIntro();
    }
}
