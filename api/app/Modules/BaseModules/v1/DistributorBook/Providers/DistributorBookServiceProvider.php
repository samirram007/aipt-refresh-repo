<?php

namespace App\Modules\BaseModules\v1\DistributorBook\Providers;

use App\Modules\BaseModules\v1\DistributorBook\Contracts\DistributorBookRepositoryInterface;
use App\Modules\BaseModules\v1\DistributorBook\Contracts\DistributorBookServiceInterface;
use App\Modules\BaseModules\v1\DistributorBook\Repositories\DistributorBookRepository;
use App\Modules\BaseModules\v1\DistributorBook\Services\DistributorBookService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DistributorBookServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DistributorBookServiceInterface::class, DistributorBookService::class);
        $this->app->bind(DistributorBookRepositoryInterface::class, DistributorBookRepository::class);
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
