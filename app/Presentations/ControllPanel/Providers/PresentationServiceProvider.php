<?php

namespace App\Presentations\ControllPanel\Providers;

use Illuminate\Support\ServiceProvider;

class PresentationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // load presentation-specific routes
        $routesPath = app_path('Presentations/ControllPanel/Routes/cpRoutes.php');
        if (file_exists($routesPath)) {
            $this->loadRoutesFrom($routesPath);
        }
    }
}