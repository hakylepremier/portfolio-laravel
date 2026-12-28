<?php

namespace App\Filament\Resources\Kinds\Pages;

use App\Filament\Resources\Kinds\KindResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKinds extends ListRecords
{
    protected static string $resource = KindResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
