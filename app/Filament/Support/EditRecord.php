<?php

namespace App\Filament\Support;

use Filament\Resources\Pages\EditRecord as FilamentEditRecord;

abstract class EditRecord extends FilamentEditRecord
{
    /**
     * The name of the thing being edited, as it was last saved.
     */
    public function getTitle(): string
    {
        $record = $this->getRecord();

        return $record->title ?: $record->name ?: 'Edit '.static::getResource()::getModelLabel();
    }
}
