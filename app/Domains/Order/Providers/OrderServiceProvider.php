<?php

namespace App\Domains\Order\Providers;

use App\Domains\Order\Contracts\OrderRepositoryContract;
use App\Domains\Order\Services\OrderService;
use Illuminate\Support\ServiceProvider;

class OrderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind the repository to the container
        $this->app->singleton(OrderRepositoryContract::class, OrderService::class);

        // Easy access
        $this->app->singleton('order.repository', fn() => new OrderService());
    }

    public function boot(): void
    {
        //
    }
}