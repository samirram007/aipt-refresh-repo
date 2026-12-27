<?php

namespace App\Modules\TenantModules\v1\Vendor\Providers;

use App\Modules\TenantModules\v1\Vendor\Contracts\VendorServiceInterface;
use App\Modules\TenantModules\v1\Vendor\Services\VendorService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VendorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VendorServiceInterface::class, VendorService::class);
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
