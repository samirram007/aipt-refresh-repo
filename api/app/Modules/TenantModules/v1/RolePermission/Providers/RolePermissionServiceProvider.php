<?php

namespace App\Modules\TenantModules\v1\RolePermission\Providers;

use App\Modules\TenantModules\v1\RolePermission\Contracts\RolePermissionServiceInterface;
use App\Modules\TenantModules\v1\RolePermission\Services\RolePermissionService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class RolePermissionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RolePermissionServiceInterface::class, RolePermissionService::class);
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
