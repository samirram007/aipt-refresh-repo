<?php

namespace App\Modules\TenantModules\v1\SalaryComponent\Providers;

use App\Modules\TenantModules\v1\SalaryComponent\Contracts\SalaryComponentServiceInterface;
use App\Modules\TenantModules\v1\SalaryComponent\Services\SalaryComponentService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SalaryComponentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SalaryComponentServiceInterface::class, SalaryComponentService::class);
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
