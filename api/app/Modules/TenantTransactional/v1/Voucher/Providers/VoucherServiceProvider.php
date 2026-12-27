<?php

namespace App\Modules\TenantTransactional\v1\Voucher\Providers;

use App\Modules\TenantTransactional\v1\Voucher\Contracts\VoucherServiceInterface;
use App\Modules\TenantTransactional\v1\Voucher\Services\VoucherService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherServiceInterface::class, VoucherService::class);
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
