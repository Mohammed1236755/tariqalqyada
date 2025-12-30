<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Foundation\Application;
use App\Http\Middleware\DashboardLivewireLayout;

class DashboardServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind('dashboard', function (Application $app) {
            return new DashboardLivewireLayout;
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
