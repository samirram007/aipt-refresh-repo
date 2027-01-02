<?php

namespace App\Modules\BaseModules\v1\Vehicle\Providers;

use App\Modules\BaseModules\v1\Vehicle\Contracts\VehicleRepositoryInterface;
use App\Modules\BaseModules\v1\Vehicle\Contracts\VehicleServiceInterface;
use App\Modules\BaseModules\v1\Vehicle\Repositories\VehicleRepository;
use App\Modules\BaseModules\v1\Vehicle\Services\VehicleService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VehicleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VehicleServiceInterface::class, VehicleService::class);
        $this->app->bind(VehicleRepositoryInterface::class, VehicleRepository::class);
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
