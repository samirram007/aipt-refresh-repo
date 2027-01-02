<?php

namespace App\Modules\BaseModules\v1\Designation\Providers;

use App\Modules\BaseModules\v1\Designation\Contracts\DesignationRepositoryInterface;
use App\Modules\BaseModules\v1\Designation\Contracts\DesignationServiceInterface;
use App\Modules\BaseModules\v1\Designation\Repositories\DesignationRepository;
use App\Modules\BaseModules\v1\Designation\Services\DesignationService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DesignationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DesignationServiceInterface::class, DesignationService::class);
        $this->app->bind(DesignationRepositoryInterface::class, DesignationRepository::class);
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
