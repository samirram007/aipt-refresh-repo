<?php

namespace App\Modules\BaseModules\v1\AppMaintenance\Providers;

use App\Modules\BaseModules\v1\AppMaintenance\Contracts\AppMaintenanceRepositoryInterface;
use App\Modules\BaseModules\v1\AppMaintenance\Contracts\AppMaintenanceServiceInterface;
use App\Modules\BaseModules\v1\AppMaintenance\Repositories\AppMaintenanceRepository;
use App\Modules\BaseModules\v1\AppMaintenance\Services\AppMaintenanceService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppMaintenanceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AppMaintenanceServiceInterface::class, AppMaintenanceService::class);
        $this->app->bind(AppMaintenanceRepositoryInterface::class, AppMaintenanceRepository::class);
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
