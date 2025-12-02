<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    public function boot(): void
    {
        $this->routes(function () {

 // 🔹 Carica TUTTI i file in routes/api/ e sottocartelle
        foreach (glob(base_path('routes/api/**/*.php')) as $apiRouteFile) {
            Route::prefix('api')
                ->middleware('api')
                ->group($apiRouteFile);
        }

        // 🔹 Carica TUTTI i file in routes/web/ e sottocartelle
        foreach (glob(base_path('routes/web/**/*.php')) as $webRouteFile) {
            Route::middleware('web')
                ->group($webRouteFile);
        }



            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));
        });
    }
}
