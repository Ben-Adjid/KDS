<?php

namespace App\Providers\Filament;

use App\Filament\Auth\ConnexionAdmin;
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
                PanelsRenderHook::SIMPLE_PAGE_START,
                fn () => view('filament.auth.marque'),
            )
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->sidebarCollapsibleOnDesktop()
            ->unsavedChangesAlerts()
            // Couleur principale provisoire, à remplacer par la couleur du logo (Q-03, à confirmer).
            // Gamme de bleu nuit issue de la couleur du site (#1F3A5F au niveau 600), au lieu du bleu par défaut.
            ->colors([
                'primary' => [
                    50 => '#eef3f9',
                    100 => '#d9e4f1',
                    200 => '#b3c7de',
                    300 => '#88a8c9',
                    400 => '#5f88b3',
                    500 => '#3d6a98',
                    600 => '#1f3a5f',
                    700 => '#1a3252',
                    800 => '#14263f',
                    900 => '#0f1d31',
                    950 => '#0a1424',
                ],
            ])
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
