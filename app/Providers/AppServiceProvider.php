<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind singleton agar Google Client hanya dibuat saat benar-benar dipakai
        // (lazy), sehingga aplikasi tetap jalan walau kredensial belum diset.
        $this->app->singleton(\App\Services\GoogleSheetService::class, function () {
            return new \App\Services\GoogleSheetService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
