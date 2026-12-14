<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\BroadcastOverviewStats;
use App\Filament\Widgets\LatestBroadcastLogsWidget;
use App\Filament\Widgets\LatestNewsArticlesWidget;
use App\Filament\Widgets\VisitorTrafficChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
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
            ->login()
            ->brandName('NUSA TV Indonesia • MCR')
            ->brandLogo(fn () => view('filament.brand-logo'))
            ->brandLogoHeight('2.4rem')
            ->favicon(asset('images/nusa-tv-logo.svg'))
            ->colors([
                'primary' => Color::Red,
                'gray' => Color::Slate,
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
            ])
            ->darkMode(true)
            ->sidebarCollapsibleOnDesktop()
            ->navigationItems([
                NavigationItem::make('Lihat Website')
                    ->url(fn (): string => url('/'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-globe-alt')
                    ->sort(1),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString('
                    <style>
                        .fi-wi-stats-overview-stat-label {
                            font-size: 0.78rem !important;
                            line-height: 1.25 !important;
                        }
                        .fi-wi-stats-overview-stat-value {
                            font-size: 1.15rem !important;
                            line-height: 1.3 !important;
                            word-break: break-word !important;
                            overflow-wrap: anywhere !important;
                        }
                        .fi-wi-stats-overview-stat-description {
                            font-size: 0.72rem !important;
                            line-height: 1.35 !important;
                        }
                    </style>
                ')
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): HtmlString => new HtmlString('
                    <div style="margin-top: 14px; text-align: center;">
                        <a href="' . e(url('/')) . '" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.875rem; font-weight: 600; color: #475569; text-decoration: none;">
                            ← Kembali ke Website
                        </a>
                    </div>
                ')
            )
            ->navigationGroups([
                NavigationGroup::make('Control Room & Playout'),
                NavigationGroup::make('Redaksi & Konten TV'),
                NavigationGroup::make('Tim & Interaksi'),
                NavigationGroup::make('Sistem & Pengaturan'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                BroadcastOverviewStats::class,
                LatestNewsArticlesWidget::class,
                VisitorTrafficChart::class,
                LatestBroadcastLogsWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
