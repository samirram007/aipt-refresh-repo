<?php

namespace App\Modules\TenantModules\v1\CostCategory\Providers;

use App\Modules\TenantModules\v1\CostCategory\Contracts\CostCategoryServiceInterface;
use App\Modules\TenantModules\v1\CostCategory\Services\CostCategoryService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CostCategoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CostCategoryServiceInterface::class, CostCategoryService::class);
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
