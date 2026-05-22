<?php

namespace App\Domains\Driver\Providers;

use App\Domains\Driver\Contracts\DriverRepositoryContract;
use App\Domains\Driver\Services\DriverService;
use Illuminate\Support\ServiceProvider;

class DriverServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DriverRepositoryContract::class, DriverService::class);
        $this->app->singleton('driver.repository', fn() => new DriverService());
    }

    public function boot(): void
    {
        //
    }
}