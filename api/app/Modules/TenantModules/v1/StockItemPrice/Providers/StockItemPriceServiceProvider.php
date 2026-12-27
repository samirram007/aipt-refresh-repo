<?php

namespace App\Modules\TenantModules\v1\StockItemPrice\Providers;

use App\Modules\TenantModules\v1\StockItemPrice\Contracts\StockItemPriceServiceInterface;
use App\Modules\TenantModules\v1\StockItemPrice\Services\StockItemPriceService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockItemPriceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockItemPriceServiceInterface::class, StockItemPriceService::class);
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
