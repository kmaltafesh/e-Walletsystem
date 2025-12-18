<?php

namespace App\Providers\Filament;

use App\Filament\Pages\TwoFactorSettings;
use App\Http\Middleware\EnsureTwoFactorCodeIsValid;
use Filament\Auth\Pages\Register;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Leandrocfe\FilamentApexCharts\FilamentApexChartsPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->authGuard('web') // ← أهم شيء
            ->login()
            
            // تفعيل التسجيل باستخدام صفحتنا المخصصة
            ->registration(Register::class) 
            
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
                TwoFactorSettings::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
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
                // يتم تطبيق هذا الـ Middleware بعد المصادقة لضمان أن المستخدم يملك صلاحية الوصول
                Authenticate::class,
                EnsureTwoFactorCodeIsValid::class,
            ])
            ->plugins([
                FilamentApexChartsPlugin::make(),
            ]);
            
            
            /*
            ملاحظة هامة حول الأمان:
            تمت إزالة قيد الـ Middleware المُغلَق الذي وضعته.
            نحن نعتمد الآن على دالة canAccessPanel في نموذج User لتحديد
            ما إذا كان المستخدم (الذي يملك دور admin أو agent) مخولاً لدخول هذه اللوحة.
            */
    }
}