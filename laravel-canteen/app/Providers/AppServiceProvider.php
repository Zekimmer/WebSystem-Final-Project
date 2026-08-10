<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useTailwind();

        // Belt-and-suspenders alongside trustProxies() in bootstrap/app.php:
        // the request may pass through more than one proxy hop before
        // reaching the app (e.g. Cloudflare in front of Render's own edge),
        // so explicitly forcing https in production doesn't rely on every
        // hop in that chain forwarding X-Forwarded-Proto correctly.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
