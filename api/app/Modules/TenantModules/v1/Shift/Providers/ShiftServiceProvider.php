<?php

namespace App\Modules\TenantModules\v1\Shift\Providers;

use App\Modules\TenantModules\v1\Shift\Contracts\ShiftServiceInterface;
use App\Modules\TenantModules\v1\Shift\Services\ShiftService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ShiftServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ShiftServiceInterface::class, ShiftService::class);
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
