<?php

namespace App\Modules\TenantTransactional\v1\ReceiptVoucher\Providers;

use App\Modules\TenantTransactional\v1\ReceiptVoucher\Contracts\ReceiptVoucherServiceInterface;
use App\Modules\TenantTransactional\v1\ReceiptVoucher\Services\ReceiptVoucherService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ReceiptVoucherServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ReceiptVoucherServiceInterface::class, ReceiptVoucherService::class);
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
