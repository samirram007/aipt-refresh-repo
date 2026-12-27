<?php

namespace App\Modules\TenantModules\v1\StockGroup\Providers;

use App\Modules\TenantModules\v1\StockGroup\Contracts\StockGroupServiceInterface;
use App\Modules\TenantModules\v1\StockGroup\Services\StockGroupService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockGroupServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockGroupServiceInterface::class, StockGroupService::class);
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
