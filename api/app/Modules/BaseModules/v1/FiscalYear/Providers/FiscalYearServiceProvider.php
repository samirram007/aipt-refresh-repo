<?php

namespace App\Modules\BaseModules\v1\FiscalYear\Providers;

use App\Modules\BaseModules\v1\FiscalYear\Contracts\FiscalYearRepositoryInterface;
use App\Modules\BaseModules\v1\FiscalYear\Contracts\FiscalYearServiceInterface;
use App\Modules\BaseModules\v1\FiscalYear\Repositories\FiscalYearRepository;
use App\Modules\BaseModules\v1\FiscalYear\Services\FiscalYearService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class FiscalYearServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(FiscalYearServiceInterface::class, FiscalYearService::class);
        $this->app->bind(FiscalYearRepositoryInterface::class, FiscalYearRepository::class);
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
