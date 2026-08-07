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
        // Render (and most PaaS providers) terminate TLS at their own
        // proxy and forward plain HTTP internally. Without this, Laravel
        // generates http:// URLs for redirects, which the browser then
        // blocks as mixed content since the page itself is https://.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}