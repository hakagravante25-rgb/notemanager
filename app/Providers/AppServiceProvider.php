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
        $scheme = request()->header('x-forwarded-proto', request()->getScheme());
        $host = request()->header('x-forwarded-host', request()->getHost());

        if ($scheme && $host) {
            URL::forceRootUrl($scheme.'://'.$host);
            URL::forceScheme($scheme);
        }
    }
}
