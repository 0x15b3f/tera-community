<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Driver;
use App\Models\Offer;
use App\Models\Place;
use App\Models\Setting;
use App\Models\Teacher;
use App\Observers\MirrorObserver;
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

        // Keep the app's mirror copy current after any change to the directory.
        foreach ([Place::class, Category::class, Setting::class, Teacher::class, Driver::class, Offer::class] as $model) {
            $model::observe(MirrorObserver::class);
        }

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
