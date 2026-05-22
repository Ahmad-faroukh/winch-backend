<?php

namespace App\Domains\Driver\Providers;

use App\Domains\Driver\Contracts\DriverContract;
use App\Domains\Driver\Services\DriverService;
use Illuminate\Support\ServiceProvider;

class DriverServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DriverContract::class, DriverService::class);
        $this->app->singleton('driver.service', fn() => new DriverService());
    }

    public function boot(): void
    {
        //
    }
}