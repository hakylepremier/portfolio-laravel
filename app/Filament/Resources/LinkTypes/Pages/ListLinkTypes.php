<?php

namespace App\Filament\Resources\LinkTypes\Pages;

use App\Filament\Resources\LinkTypes\LinkTypeResource;
use App\Filament\Support\ListRecords;
use Filament\Actions\CreateAction;

class ListLinkTypes extends ListRecords
{
    protected static string $resource = LinkTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
