<?php

namespace App\Modules\BaseModules\v1\Module\Providers;

use App\Modules\BaseModules\v1\Module\Contracts\ModuleRepositoryInterface;
use App\Modules\BaseModules\v1\Module\Contracts\ModuleServiceInterface;
use App\Modules\BaseModules\v1\Module\Repositories\ModuleRepository;
use App\Modules\BaseModules\v1\Module\Services\ModuleService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ModuleServiceInterface::class, ModuleService::class);
        $this->app->bind(ModuleRepositoryInterface::class, ModuleRepository::class);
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
