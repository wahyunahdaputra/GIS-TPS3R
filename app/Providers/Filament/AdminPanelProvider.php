<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
// use LaraZeus\DynamicDashboard\DynamicDashboardPlugin;
use App\Filament\Pages\Dashboard; 
use App\Filament\Widgets\MyAccountWidget;
use App\Filament\Widgets\PetaLokasiWidget;
use App\Filament\Resources\WargaResource;
use App\Filament\Resources\PengaduanResource;
use App\Filament\Resources\LokasiResource;
use App\Filament\Resources\SampahResource;
use App\Filament\Resources\HistoriResource;
// use LaraZeus\DynamicDashboard\Filament\Resources\LayoutResource;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->spa()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandLogo(asset('images/logo-tps.png'))
            ->brandLogoHeight('3rem')
            ->sidebarCollapsibleOnDesktop()
            ->globalSearch(true)
            // ->notifications(true)
            ->font('Poppins')
            ->databaseNotifications() // Aktifkan notifikasi database
            ->databaseNotificationsPolling('5s')
            ->colors([
                'primary' => Color::Green,
            ])
            
            // ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            // ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])

            ->resources([
                WargaResource::class,
                PengaduanResource::class,
                LokasiResource::class,
                SampahResource::class,
                HistoriResource::class,
                // LayoutResource::class, // <-- Resource dari LaraZeus
            ])

            ->plugins([
                // DynamicDashboardPlugin::make()
                //     // ->models([
                //     //     'Layout' => \LaraZeus\DynamicDashboard\Models\Layout::class,
                //     //     'Columns' => \LaraZeus\DynamicDashboard\Models\Columns::class
                //     // ])
                
                //     // ->uploadDisk('public')
                //     // ->uploadDirectory('layouts')
                
                //     // ->navigationGroupLabel('Dynamic Dashboard')
                
                //     // ->hideLayoutResource()
                
                //     // ->defaultLayout('dashboard-i')
            ])

            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                PetaLokasiWidget::class,
                MyAccountWidget::class,
            //     // Widgets\FilamentInfoWidget::class,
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
