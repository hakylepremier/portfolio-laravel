<?php

namespace App\Filament\Resources\Kinds\Pages;

use App\Filament\Resources\Kinds\KindResource;
use App\Filament\Support\EditRecord;
use Filament\Actions\DeleteAction;

class EditKind extends EditRecord
{
    protected static string $resource = KindResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
