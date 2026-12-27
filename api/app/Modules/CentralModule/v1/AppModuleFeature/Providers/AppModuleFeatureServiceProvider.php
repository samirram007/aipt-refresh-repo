<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Providers;

use App\Modules\CentralModule\v1\AppModuleFeature\Contracts\AppModuleFeatureServiceInterface;
use App\Modules\CentralModule\v1\AppModuleFeature\Services\AppModuleFeatureService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppModuleFeatureServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AppModuleFeatureServiceInterface::class, AppModuleFeatureService::class);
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
