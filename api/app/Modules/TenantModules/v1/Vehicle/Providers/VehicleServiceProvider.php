<?php

namespace App\Modules\TenantModules\v1\Vehicle\Providers;

use App\Modules\TenantModules\v1\Vehicle\Contracts\VehicleServiceInterface;
use App\Modules\TenantModules\v1\Vehicle\Services\VehicleService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VehicleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VehicleServiceInterface::class, VehicleService::class);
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
