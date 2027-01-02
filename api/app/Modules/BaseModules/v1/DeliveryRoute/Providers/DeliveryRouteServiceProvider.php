<?php

namespace App\Modules\BaseModules\v1\DeliveryRoute\Providers;

use App\Modules\BaseModules\v1\DeliveryRoute\Contracts\DeliveryRouteRepositoryInterface;
use App\Modules\BaseModules\v1\DeliveryRoute\Contracts\DeliveryRouteServiceInterface;
use App\Modules\BaseModules\v1\DeliveryRoute\Repositories\DeliveryRouteRepository;
use App\Modules\BaseModules\v1\DeliveryRoute\Services\DeliveryRouteService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DeliveryRouteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DeliveryRouteServiceInterface::class, DeliveryRouteService::class);
        $this->app->bind(DeliveryRouteRepositoryInterface::class, DeliveryRouteRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutes();
        $this->loadMigrations();
    }

    private function loadRoutes(): void
    {
        Route::middleware('api')
            ->prefix('api/v1')
            ->group(__DIR__.'/../Routes/api.php');
    }

    private function loadMigrations(): void {}
}
