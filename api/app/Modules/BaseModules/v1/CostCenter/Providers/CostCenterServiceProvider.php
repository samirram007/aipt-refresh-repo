<?php

namespace App\Modules\BaseModules\v1\CostCenter\Providers;

use App\Modules\BaseModules\v1\CostCenter\Contracts\CostCenterRepositoryInterface;
use App\Modules\BaseModules\v1\CostCenter\Contracts\CostCenterServiceInterface;
use App\Modules\BaseModules\v1\CostCenter\Repositories\CostCenterRepository;
use App\Modules\BaseModules\v1\CostCenter\Services\CostCenterService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CostCenterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CostCenterServiceInterface::class, CostCenterService::class);
        $this->app->bind(CostCenterRepositoryInterface::class, CostCenterRepository::class);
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
