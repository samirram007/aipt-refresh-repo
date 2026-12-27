<?php

namespace App\Modules\TenantTransactional\v1\VoucherPaymentMode\Providers;

use App\Modules\TenantTransactional\v1\VoucherPaymentMode\Contracts\VoucherPaymentModeServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherPaymentMode\Services\VoucherPaymentModeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherPaymentModeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherPaymentModeServiceInterface::class, VoucherPaymentModeService::class);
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
