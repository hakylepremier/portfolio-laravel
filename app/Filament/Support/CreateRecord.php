<?php

namespace App\Filament\Support;

use Filament\Resources\Pages\CreateRecord as FilamentCreateRecord;

abstract class CreateRecord extends FilamentCreateRecord
{
    public function getTitle(): string
    {
        return 'New '.static::getResource()::getModelLabel();
    }
}
