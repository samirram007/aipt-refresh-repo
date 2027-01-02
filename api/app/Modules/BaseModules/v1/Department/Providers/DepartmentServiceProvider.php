<?php

namespace App\Modules\BaseModules\v1\Department\Providers;

use App\Modules\BaseModules\v1\Department\Contracts\DepartmentRepositoryInterface;
use App\Modules\BaseModules\v1\Department\Contracts\DepartmentServiceInterface;
use App\Modules\BaseModules\v1\Department\Repositories\DepartmentRepository;
use App\Modules\BaseModules\v1\Department\Services\DepartmentService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DepartmentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DepartmentServiceInterface::class, DepartmentService::class);
        $this->app->bind(DepartmentRepositoryInterface::class, DepartmentRepository::class);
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
