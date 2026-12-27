<?php

namespace App\Modules\TenantModules\v1\Designation\Providers;

use App\Modules\TenantModules\v1\Designation\Contracts\DesignationServiceInterface;
use App\Modules\TenantModules\v1\Designation\Services\DesignationService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DesignationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DesignationServiceInterface::class, DesignationService::class);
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
