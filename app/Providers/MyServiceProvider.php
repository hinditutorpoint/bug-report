<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\MyService;

class MyServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('myservice', function ($app) {
            return new MyService();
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
