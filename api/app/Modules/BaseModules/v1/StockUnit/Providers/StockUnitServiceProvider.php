<?php

namespace App\Modules\BaseModules\v1\StockUnit\Providers;

use App\Modules\BaseModules\v1\StockUnit\Contracts\StockUnitRepositoryInterface;
use App\Modules\BaseModules\v1\StockUnit\Contracts\StockUnitServiceInterface;
use App\Modules\BaseModules\v1\StockUnit\Repositories\StockUnitRepository;
use App\Modules\BaseModules\v1\StockUnit\Services\StockUnitService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockUnitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockUnitServiceInterface::class, StockUnitService::class);
        $this->app->bind(StockUnitRepositoryInterface::class, StockUnitRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutes();
    }

    private function loadRoutes(): void
    {
        Route::middleware('api')
            ->prefix('api/v1')
            ->group(__DIR__.'/../Routes/api.php');
    }
}
