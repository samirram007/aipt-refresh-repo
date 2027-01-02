<?php

namespace App\Modules\BaseModules\v1\StockSummary\Providers;

use App\Modules\BaseModules\v1\StockSummary\Contracts\StockSummaryRepositoryInterface;
use App\Modules\BaseModules\v1\StockSummary\Contracts\StockSummaryServiceInterface;
use App\Modules\BaseModules\v1\StockSummary\Repositories\StockSummaryRepository;
use App\Modules\BaseModules\v1\StockSummary\Services\StockSummaryService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockSummaryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockSummaryServiceInterface::class, StockSummaryService::class);
        $this->app->bind(StockSummaryRepositoryInterface::class, StockSummaryRepository::class);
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
