<?php

namespace App\Modules\TransactionModules\v1\VoucherPaymentMode\Providers;

use App\Modules\TransactionModules\v1\VoucherPaymentMode\Contracts\VoucherPaymentModeRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Contracts\VoucherPaymentModeServiceInterface;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Repositories\VoucherPaymentModeRepository;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Services\VoucherPaymentModeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherPaymentModeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherPaymentModeServiceInterface::class, VoucherPaymentModeService::class);
        $this->app->bind(VoucherPaymentModeRepositoryInterface::class, VoucherPaymentModeRepository::class);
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
