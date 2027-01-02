<?php

namespace App\Modules\BaseModules\v1\DeliveryVehicle\Providers;

use App\Modules\BaseModules\v1\DeliveryVehicle\Contracts\DeliveryVehicleRepositoryInterface;
use App\Modules\BaseModules\v1\DeliveryVehicle\Contracts\DeliveryVehicleServiceInterface;
use App\Modules\BaseModules\v1\DeliveryVehicle\Repositories\DeliveryVehicleRepository;
use App\Modules\BaseModules\v1\DeliveryVehicle\Services\DeliveryVehicleService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DeliveryVehicleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DeliveryVehicleServiceInterface::class, DeliveryVehicleService::class);
        $this->app->bind(DeliveryVehicleRepositoryInterface::class, DeliveryVehicleRepository::class);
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
