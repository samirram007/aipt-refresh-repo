<?php

namespace App\Modules\BaseModules\v1\StorageUnit\Providers;

use App\Modules\BaseModules\v1\StorageUnit\Contracts\StorageUnitRepositoryInterface;
use App\Modules\BaseModules\v1\StorageUnit\Contracts\StorageUnitServiceInterface;
use App\Modules\BaseModules\v1\StorageUnit\Repositories\StorageUnitRepository;
use App\Modules\BaseModules\v1\StorageUnit\Services\StorageUnitService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StorageUnitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StorageUnitServiceInterface::class, StorageUnitService::class);
        $this->app->bind(StorageUnitRepositoryInterface::class, StorageUnitRepository::class);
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
