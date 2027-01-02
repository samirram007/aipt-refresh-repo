<?php

namespace App\Modules\BaseModules\v1\StockItem\Providers;

use App\Modules\BaseModules\v1\StockItem\Contracts\StockItemRepositoryInterface;
use App\Modules\BaseModules\v1\StockItem\Contracts\StockItemServiceInterface;
use App\Modules\BaseModules\v1\StockItem\Repositories\StockItemRepository;
use App\Modules\BaseModules\v1\StockItem\Services\StockItemService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockItemServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockItemServiceInterface::class, StockItemService::class);
        $this->app->bind(StockItemRepositoryInterface::class, StockItemRepository::class);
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
