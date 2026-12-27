<?php

namespace App\Modules\TenantModules\v1\Transporter\Providers;

use App\Modules\TenantModules\v1\Transporter\Contracts\TransporterServiceInterface;
use App\Modules\TenantModules\v1\Transporter\Services\TransporterService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class TransporterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TransporterServiceInterface::class, TransporterService::class);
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
