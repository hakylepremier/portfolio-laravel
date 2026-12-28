<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\Login as FilamentLogin;

class Login extends FilamentLogin
{
    public function getHeading(): string
    {
        return 'Welcome back';
    }

    public function getSubheading(): string
    {
        return 'Sign in to edit the site.';
    }
}
