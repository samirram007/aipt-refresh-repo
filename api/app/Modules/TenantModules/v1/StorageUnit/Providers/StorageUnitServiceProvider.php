<?php

namespace App\Modules\TenantModules\v1\StorageUnit\Providers;

use App\Modules\TenantModules\v1\StorageUnit\Contracts\StorageUnitServiceInterface;
use App\Modules\TenantModules\v1\StorageUnit\Services\StorageUnitService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StorageUnitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StorageUnitServiceInterface::class, StorageUnitService::class);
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
