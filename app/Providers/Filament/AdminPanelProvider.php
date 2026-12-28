<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Login;
use App\Filament\Support\LogoAvatarProvider;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->profile(isSimple: false)
            ->brandName('Humphrey Yeboah')
            ->brandLogo(fn (): View => view('filament.logo'))
            ->brandLogoHeight('auto')
            ->defaultAvatarProvider(LogoAvatarProvider::class)
            ->favicon(asset('favicon.svg'))
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->font('Inter', provider: LocalFontProvider::class)
            ->monoFont('JetBrains Mono', provider: LocalFontProvider::class)
            ->renderHook(PanelsRenderHook::HEAD_START, fn (): string => Blade::render('@fonts'))
            ->colors([
                // The greys and blues of the website, filled in to make Filament's eleven steps.
                'gray' => [
                    50 => '#f6f7f8', 100 => '#e9edf1', 200 => '#e1e7ed', 300 => '#c3d2e1', 400 => '#92adc9', 500 => '#587189',
                    600 => '#4a5f75', 700 => '#33485d', 800 => '#233648', 900 => '#1a2734', 950 => '#101922',
                ],
                'primary' => [
                    50 => '#eef6fe', 100 => '#d9eafd', 200 => '#b5d6fb', 300 => '#84bbf8', 400 => '#4b9cf3', 500 => '#137fec',
                    600 => '#0f6fd0', 700 => '#0d5cad', 800 => '#0f4b89', 900 => '#113f70', 950 => '#0c2847',
                ],
                'success' => Color::hex('#22c55e'),
                'warning' => Color::hex('#f59e0b'),
            ])
            ->navigationGroups(['Website', 'Labels'])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
