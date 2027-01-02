<?php

namespace App\Modules\BaseModules\v1\Employee\Providers;

use App\Modules\BaseModules\v1\Employee\Contracts\EmployeeRepositoryInterface;
use App\Modules\BaseModules\v1\Employee\Contracts\EmployeeServiceInterface;
use App\Modules\BaseModules\v1\Employee\Repositories\EmployeeRepository;
use App\Modules\BaseModules\v1\Employee\Services\EmployeeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class EmployeeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EmployeeServiceInterface::class, EmployeeService::class);
        $this->app->bind(EmployeeRepositoryInterface::class, EmployeeRepository::class);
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
