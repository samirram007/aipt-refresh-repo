<?php

namespace App\Modules\TenantModules\v1\Employee\Providers;

use App\Modules\TenantModules\v1\Employee\Contracts\EmployeeServiceInterface;
use App\Modules\TenantModules\v1\Employee\Services\EmployeeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class EmployeeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EmployeeServiceInterface::class, EmployeeService::class);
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
