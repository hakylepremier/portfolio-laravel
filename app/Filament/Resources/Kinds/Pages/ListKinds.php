<?php

namespace App\Filament\Resources\Kinds\Pages;

use App\Filament\Resources\Kinds\KindResource;
use App\Filament\Support\ListRecords;
use Filament\Actions\CreateAction;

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
