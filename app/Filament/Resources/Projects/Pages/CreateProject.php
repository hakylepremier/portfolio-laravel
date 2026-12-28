<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\Concerns\PreviewsProject;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Support\CreateRecord;

class CreateProject extends CreateRecord
{
    use PreviewsProject;

    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->fillFromJsonAction()];
    }
}
