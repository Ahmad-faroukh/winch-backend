<?php

namespace App\Providers;

use App\Domains\Driver\Providers\DriverServiceProvider;
use App\Domains\Order\Providers\OrderServiceProvider;
use App\Presentations\ControllPanel\Providers\PresentationServiceProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(OrderServiceProvider::class);
        $this->app->register(DriverServiceProvider::class);
        $this->app->register(PresentationServiceProvider::class);
    }

    public function boot(): void
    {
        //
    }
}