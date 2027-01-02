<?php

namespace App\Modules\BaseModules\v1\UserFiscalYear\Providers;

use App\Modules\BaseModules\v1\UserFiscalYear\Contracts\UserFiscalYearRepositoryInterface;
use App\Modules\BaseModules\v1\UserFiscalYear\Contracts\UserFiscalYearServiceInterface;
use App\Modules\BaseModules\v1\UserFiscalYear\Repositories\UserFiscalYearRepository;
use App\Modules\BaseModules\v1\UserFiscalYear\Services\UserFiscalYearService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class UserFiscalYearServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserFiscalYearServiceInterface::class, UserFiscalYearService::class);
        $this->app->bind(UserFiscalYearRepositoryInterface::class, UserFiscalYearRepository::class);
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
