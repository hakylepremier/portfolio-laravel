<?php

namespace App\Filament\Support;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

/**
 * Filament's own provider sends the user's name to an outside service.
 */
class LogoAvatarProvider implements AvatarProvider
{
    public function get(Model|Authenticatable $record): string
    {
        return asset('favicon.svg');
    }
}
