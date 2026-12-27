<?php

namespace App\Modules\TenantModules\v1\VoucherType\Providers;

use App\Modules\TenantModules\v1\VoucherType\Contracts\VoucherTypeServiceInterface;
use App\Modules\TenantModules\v1\VoucherType\Services\VoucherTypeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherTypeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherTypeServiceInterface::class, VoucherTypeService::class);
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
