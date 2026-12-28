<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * The background of a project's band on the homepage.
 */
enum Theme: string implements HasLabel
{
    case Dark = 'dark';
    case Light = 'light';
    case Blue = 'blue';

    public function getLabel(): string
    {
        return $this->name;
    }
}
