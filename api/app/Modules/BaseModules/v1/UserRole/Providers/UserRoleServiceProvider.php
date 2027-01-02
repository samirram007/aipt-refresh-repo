<?php

namespace App\Modules\BaseModules\v1\UserRole\Providers;

use App\Modules\BaseModules\v1\UserRole\Contracts\UserRoleRepositoryInterface;
use App\Modules\BaseModules\v1\UserRole\Contracts\UserRoleServiceInterface;
use App\Modules\BaseModules\v1\UserRole\Repositories\UserRoleRepository;
use App\Modules\BaseModules\v1\UserRole\Services\UserRoleService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class UserRoleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRoleServiceInterface::class, UserRoleService::class);
        $this->app->bind(UserRoleRepositoryInterface::class, UserRoleRepository::class);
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
