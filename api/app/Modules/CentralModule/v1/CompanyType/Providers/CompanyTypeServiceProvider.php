<?php

namespace App\Modules\CentralModule\v1\CompanyType\Providers;

use App\Modules\CentralModule\v1\CompanyType\Contracts\CompanyTypeServiceInterface;
use App\Modules\CentralModule\v1\CompanyType\Services\CompanyTypeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CompanyTypeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CompanyTypeServiceInterface::class, CompanyTypeService::class);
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
