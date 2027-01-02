<?php

namespace App\Modules\BaseModules\v1\Distributor\Providers;

use App\Modules\BaseModules\v1\Distributor\Contracts\DistributorRepositoryInterface;
use App\Modules\BaseModules\v1\Distributor\Contracts\DistributorServiceInterface;
use App\Modules\BaseModules\v1\Distributor\Repositories\DistributorRepository;
use App\Modules\BaseModules\v1\Distributor\Services\DistributorService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DistributorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DistributorServiceInterface::class, DistributorService::class);
        $this->app->bind(DistributorRepositoryInterface::class, DistributorRepository::class);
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
