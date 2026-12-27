<?php

namespace App\Modules\TenantModules\v1\Holiday\Providers;

use App\Modules\TenantModules\v1\Holiday\Contracts\HolidayServiceInterface;
use App\Modules\TenantModules\v1\Holiday\Services\HolidayService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class HolidayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HolidayServiceInterface::class, HolidayService::class);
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
