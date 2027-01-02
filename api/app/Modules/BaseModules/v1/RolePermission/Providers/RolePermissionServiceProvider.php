<?php

namespace App\Modules\BaseModules\v1\RolePermission\Providers;

use App\Modules\BaseModules\v1\RolePermission\Contracts\RolePermissionRepositoryInterface;
use App\Modules\BaseModules\v1\RolePermission\Contracts\RolePermissionServiceInterface;
use App\Modules\BaseModules\v1\RolePermission\Repositories\RolePermissionRepository;
use App\Modules\BaseModules\v1\RolePermission\Services\RolePermissionService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class RolePermissionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RolePermissionServiceInterface::class, RolePermissionService::class);
        $this->app->bind(RolePermissionRepositoryInterface::class, RolePermissionRepository::class);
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
