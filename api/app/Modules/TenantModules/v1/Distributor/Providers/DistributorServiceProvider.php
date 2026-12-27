<?php

namespace App\Modules\TenantModules\v1\Distributor\Providers;

use App\Modules\TenantModules\v1\Distributor\Contracts\DistributorServiceInterface;
use App\Modules\TenantModules\v1\Distributor\Services\DistributorService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DistributorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DistributorServiceInterface::class, DistributorService::class);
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
