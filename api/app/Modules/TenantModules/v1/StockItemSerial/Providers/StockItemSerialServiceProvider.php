<?php

namespace App\Modules\TenantModules\v1\StockItemSerial\Providers;

use App\Modules\TenantModules\v1\StockItemSerial\Contracts\StockItemSerialServiceInterface;
use App\Modules\TenantModules\v1\StockItemSerial\Services\StockItemSerialService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockItemSerialServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockItemSerialServiceInterface::class, StockItemSerialService::class);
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
