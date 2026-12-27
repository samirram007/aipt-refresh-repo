<?php

namespace App\Modules\CentralModule\v1\AppModule\Providers;

use App\Modules\CentralModule\v1\AppModule\Contracts\AppModuleServiceInterface;
use App\Modules\CentralModule\v1\AppModule\Services\AppModuleService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AppModuleServiceInterface::class, AppModuleService::class);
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
