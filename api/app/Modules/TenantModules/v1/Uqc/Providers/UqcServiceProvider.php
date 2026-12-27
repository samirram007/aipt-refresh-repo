<?php

namespace App\Modules\TenantModules\v1\Uqc\Providers;

use App\Modules\TenantModules\v1\Uqc\Contracts\UqcServiceInterface;
use App\Modules\TenantModules\v1\Uqc\Services\UqcService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class UqcServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UqcServiceInterface::class, UqcService::class);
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
