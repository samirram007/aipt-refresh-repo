<?php

namespace App\Modules\BaseModules\v1\EmployeeGroup\Providers;

use App\Modules\BaseModules\v1\EmployeeGroup\Contracts\EmployeeGroupRepositoryInterface;
use App\Modules\BaseModules\v1\EmployeeGroup\Contracts\EmployeeGroupServiceInterface;
use App\Modules\BaseModules\v1\EmployeeGroup\Repositories\EmployeeGroupRepository;
use App\Modules\BaseModules\v1\EmployeeGroup\Services\EmployeeGroupService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class EmployeeGroupServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EmployeeGroupServiceInterface::class, EmployeeGroupService::class);
        $this->app->bind(EmployeeGroupRepositoryInterface::class, EmployeeGroupRepository::class);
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
