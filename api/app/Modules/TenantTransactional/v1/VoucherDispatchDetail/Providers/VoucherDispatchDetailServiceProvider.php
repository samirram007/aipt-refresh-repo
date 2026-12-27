<?php

namespace App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Providers;

use App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Contracts\VoucherDispatchDetailServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Services\VoucherDispatchDetailService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherDispatchDetailServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherDispatchDetailServiceInterface::class, VoucherDispatchDetailService::class);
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
