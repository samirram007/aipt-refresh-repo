<?php

namespace App\Modules\BaseModules\v1\Freight\Providers;

use App\Modules\BaseModules\v1\Freight\Contracts\FreightRepositoryInterface;
use App\Modules\BaseModules\v1\Freight\Contracts\FreightServiceInterface;
use App\Modules\BaseModules\v1\Freight\Repositories\FreightRepository;
use App\Modules\BaseModules\v1\Freight\Services\FreightService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class FreightServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(FreightServiceInterface::class, FreightService::class);
        $this->app->bind(FreightRepositoryInterface::class, FreightRepository::class);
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
