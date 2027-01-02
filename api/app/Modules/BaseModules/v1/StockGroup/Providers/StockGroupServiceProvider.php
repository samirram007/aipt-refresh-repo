<?php

namespace App\Modules\BaseModules\v1\StockGroup\Providers;

use App\Modules\BaseModules\v1\StockGroup\Contracts\StockGroupRepositoryInterface;
use App\Modules\BaseModules\v1\StockGroup\Contracts\StockGroupServiceInterface;
use App\Modules\BaseModules\v1\StockGroup\Repositories\StockGroupRepository;
use App\Modules\BaseModules\v1\StockGroup\Services\StockGroupService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockGroupServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockGroupServiceInterface::class, StockGroupService::class);
        $this->app->bind(StockGroupRepositoryInterface::class, StockGroupRepository::class);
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
