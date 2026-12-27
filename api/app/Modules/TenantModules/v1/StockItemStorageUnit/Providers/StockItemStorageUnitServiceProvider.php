<?php

namespace App\Modules\TenantModules\v1\StockItemStorageUnit\Providers;

use App\Modules\TenantModules\v1\StockItemStorageUnit\Contracts\StockItemStorageUnitServiceInterface;
use App\Modules\TenantModules\v1\StockItemStorageUnit\Services\StockItemStorageUnitService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockItemStorageUnitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockItemStorageUnitServiceInterface::class, StockItemStorageUnitService::class);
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
