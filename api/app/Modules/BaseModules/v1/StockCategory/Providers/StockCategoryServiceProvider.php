<?php

namespace App\Modules\BaseModules\v1\StockCategory\Providers;

use App\Modules\BaseModules\v1\StockCategory\Contracts\StockCategoryRepositoryInterface;
use App\Modules\BaseModules\v1\StockCategory\Contracts\StockCategoryServiceInterface;
use App\Modules\BaseModules\v1\StockCategory\Repositories\StockCategoryRepository;
use App\Modules\BaseModules\v1\StockCategory\Services\StockCategoryService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockCategoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockCategoryServiceInterface::class, StockCategoryService::class);
        $this->app->bind(StockCategoryRepositoryInterface::class, StockCategoryRepository::class);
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
