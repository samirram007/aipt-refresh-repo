<?php

namespace App\Modules\TenantModules\v1\Supplier\Providers;

use App\Modules\TenantModules\v1\Supplier\Contracts\SupplierServiceInterface;
use App\Modules\TenantModules\v1\Supplier\Services\SupplierService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SupplierServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SupplierServiceInterface::class, SupplierService::class);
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
