<?php

namespace App\Filament\Support;

use Filament\Resources\Resource as FilamentResource;

abstract class Resource extends FilamentResource
{
    protected static bool $hasTitleCaseModelLabel = false;

    /**
     * One line under the heading of the list, saying what these are for.
     */
    protected static ?string $intro = null;

    public static function getIntro(): ?string
    {
        return static::$intro;
    }

    public static function getNavigationLabel(): string
    {
        return ucfirst(static::getPluralModelLabel());
    }

    public static function getBreadcrumb(): string
    {
        return ucfirst(static::getPluralModelLabel());
    }
}
