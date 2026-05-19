<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(Router $router): void
    {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        if (file_exists(base_path('routes/console.php'))) {
            $this->loadRoutesFrom(base_path('routes/console.php'));
        }
    }
}
