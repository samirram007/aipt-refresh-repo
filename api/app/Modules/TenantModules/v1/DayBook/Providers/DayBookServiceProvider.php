<?php

namespace App\Modules\TenantModules\v1\DayBook\Providers;

use App\Modules\TenantModules\v1\DayBook\Contracts\DayBookServiceInterface;
use App\Modules\TenantModules\v1\DayBook\Services\DayBookService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DayBookServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DayBookServiceInterface::class, DayBookService::class);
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
