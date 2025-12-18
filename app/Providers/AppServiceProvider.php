<?php

namespace App\Providers;

use App\Models\Payment;
use App\Models\Topup;
use App\Observers\PaymentObserver;
use App\Observers\TopupObserver;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Leandrocfe\FilamentApexCharts\FilamentApexChartsServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // تسجيل ServiceProvider الخاص بـ ApexCharts
    $this->app->register(FilamentApexChartsServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        Topup::observe(TopupObserver::class);
        Payment::observe(PaymentObserver::class);

        Fortify::twoFactorChallengeView(function () {
            return view('auth.two-factor-challenge');
        });

        Filament::registerRenderHook(
            'scripts.end',
            fn () => view('components.echo-scripts')
        );
    }
}
