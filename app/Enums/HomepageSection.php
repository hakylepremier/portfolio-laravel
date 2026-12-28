<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum HomepageSection: string implements HasLabel
{
    case Main = 'main';
    case Side = 'side';

    public function getLabel(): string
    {
        return match ($this) {
            self::Main => 'Main work',
            self::Side => 'Side project',
        };
    }
}
