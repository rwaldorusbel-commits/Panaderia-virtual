<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Widgets\PanaderiaStats;
use App\Filament\Admin\Widgets\VentasSemana;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
           ->path('admin')
             //->homeUrl('/admin')
            ->login()
            ->brandName('🥖 Panadería Virtual')
            ->font('Inter')
            ->darkMode(false)

            ->navigationItems([
    \Filament\Navigation\NavigationItem::make('Ir a la tienda')
        ->url('/tienda')
        ->icon('heroicon-o-shopping-bag')
        ->sort(100),
])
->renderHook(
    \Filament\View\PanelsRenderHook::USER_MENU_BEFORE,
    fn () => new \Illuminate\Support\HtmlString(
        '<a href="/tienda" class="text-sm font-semibold text-amber-700 hover:underline mr-4">Ir a la tienda</a>'
    )
)
            ->colors([
                'primary' => Color::Amber,
                'gray' => Color::Stone,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->navigationGroups([
                'Ventas',
                'Catálogo',
                'Inventario',
                'Configuración',
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => new HtmlString('
                    <link rel="preconnect" href="https://fonts.googleapis.com">
                    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
                    <style>
                        body, .fi-body { background-color: #faf6ef !important; }

                        .fi-sidebar {
                            background-color: #ffffff !important;
                            border-right: 1px solid #e7ddd0 !important;
                        }
                        .fi-topbar {
                            background-color: #ffffff !important;
                            border-bottom: 2px solid #b45309 !important;
                        }
                        .fi-sidebar-group-label {
                            text-transform: uppercase;
                            letter-spacing: .08em;
                            font-size: .68rem !important;
                            color: #92400e !important;
                        }
                        .fi-sidebar-item.fi-active > a,
                        .fi-sidebar-item-btn.fi-active {
                            background-color: #fef3c7 !important;
                        }

                        .fi-section, .fi-ta-ctn, .fi-wi-stats-overview-stat, .fi-wi-chart {
                            background-color: #ffffff !important;
                            border: 1px solid #e7ddd0 !important;
                            border-radius: 8px !important;
                            box-shadow: none !important;
                        }
                        .fi-ta-header-cell { background-color: #f5efe4 !important; color: #57534e !important; }

                        .fi-header-heading,
                        .fi-wi-stats-overview-stat-value,
                        .fi-simple-header-heading {
                            font-family: "Playfair Display", Georgia, serif !important;
                            color: #44261a !important;
                        }
                        .fi-btn-color-primary { background-color: #b45309 !important; }
                        .fi-btn-color-primary:hover { background-color: #92400e !important; }
                    </style>
                ')
            )
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
            ->widgets([
                PanaderiaStats::class,
                VentasSemana::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
