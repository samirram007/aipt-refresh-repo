<?php

namespace App\Modules\TenantModules\v1\StockItemBatch\Providers;

use App\Modules\TenantModules\v1\StockItemBatch\Contracts\StockItemBatchServiceInterface;
use App\Modules\TenantModules\v1\StockItemBatch\Services\StockItemBatchService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockItemBatchServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockItemBatchServiceInterface::class, StockItemBatchService::class);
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
