<?php

namespace App\Modules\BaseModules\v1\StockItemBrand\Providers;

use App\Modules\BaseModules\v1\StockItemBrand\Contracts\StockItemBrandRepositoryInterface;
use App\Modules\BaseModules\v1\StockItemBrand\Contracts\StockItemBrandServiceInterface;
use App\Modules\BaseModules\v1\StockItemBrand\Repositories\StockItemBrandRepository;
use App\Modules\BaseModules\v1\StockItemBrand\Services\StockItemBrandService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockItemBrandServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockItemBrandServiceInterface::class, StockItemBrandService::class);
        $this->app->bind(StockItemBrandRepositoryInterface::class, StockItemBrandRepository::class);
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
