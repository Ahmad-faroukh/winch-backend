<?php

namespace App\Domains\Order\Providers;

use App\Domains\Order\Contracts\OrderContract;
use App\Domains\Order\Services\OrderService;
use Illuminate\Support\ServiceProvider;

class OrderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind the service to the contract
        $this->app->singleton(OrderContract::class, OrderService::class);

        // Easy access
        $this->app->singleton('order.service', fn() => new OrderService());
    }

    public function boot(): void
    {
        //
    }
}