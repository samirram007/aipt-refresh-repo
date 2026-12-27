<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Providers;

use App\Modules\CentralModule\v1\GstRegistrationType\Contracts\GstRegistrationTypeServiceInterface;
use App\Modules\CentralModule\v1\GstRegistrationType\Services\GstRegistrationTypeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class GstRegistrationTypeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(GstRegistrationTypeServiceInterface::class, GstRegistrationTypeService::class);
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
