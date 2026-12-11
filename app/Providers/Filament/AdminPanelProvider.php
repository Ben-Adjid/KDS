<?php

namespace App\Providers\Filament;

use App\Filament\Auth\ConnexionAdmin;
use App\Support\PaletteLogo;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Administration : /admin, accès réservé aux comptes nominatifs, sans inscription (cahier §9).
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Koubra Digital Service')
            ->login(ConnexionAdmin::class)
            ->registration(null)
            // Même apparence claire que le site public ; thème du projet pour les vues personnalisées.
            ->darkMode(false)
            ->navigationGroups(['Activité', 'Catalogue', 'Site', 'Administration'])
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('filament.quitter-sans-enregistrer'),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn () => view('filament.auth.retour-site'),
            )
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->sidebarCollapsibleOnDesktop()
            // Couleurs de marque calculées depuis le logo (voir PaletteLogo) : elles suivent un changement de logo.
            ->colors([
                'primary' => PaletteLogo::ramp(),
            ])
            ->brandLogo(fn () => parametre_image('logo') ?? asset('images/logo-kds.webp'))
            ->brandLogoHeight('2.5rem')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->pages([
                Dashboard::class,
            ])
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
