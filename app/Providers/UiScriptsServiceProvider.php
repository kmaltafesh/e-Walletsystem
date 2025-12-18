<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\ServiceProvider;

class UiScriptsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // إضافة السكربت لكل صفحات Filament
        Filament::registerRenderHook(
            'scripts.end',
            fn () => view('includes.echo-script')
        );
    }
}
