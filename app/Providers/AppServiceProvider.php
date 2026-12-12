<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Di production web selalu diakses lewat HTTPS (proxy hosting), jadi pastikan
        // semua URL yang dibuat Laravel memakai https:// walau proxy tidak mengirim header.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
