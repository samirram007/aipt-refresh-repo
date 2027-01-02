<?php

namespace App\Modules\BaseModules\v1\Role\Providers;

use App\Modules\BaseModules\v1\Role\Contracts\RoleRepositoryInterface;
use App\Modules\BaseModules\v1\Role\Contracts\RoleServiceInterface;
use App\Modules\BaseModules\v1\Role\Repositories\RoleRepository;
use App\Modules\BaseModules\v1\Role\Services\RoleService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class RoleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RoleServiceInterface::class, RoleService::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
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
