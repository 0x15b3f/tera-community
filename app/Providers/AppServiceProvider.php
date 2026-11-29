<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Arabic relative dates ("منذ ساعتين") and Arabic month names.
        Carbon::setLocale('ar');

        Paginator::defaultView('components.partials.pager');

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
