<?php

namespace App\Filament\Resources\Kinds\Pages;

use App\Filament\Resources\Kinds\KindResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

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
