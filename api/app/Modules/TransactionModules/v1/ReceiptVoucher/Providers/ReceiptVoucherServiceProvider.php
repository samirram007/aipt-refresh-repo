<?php

namespace App\Modules\TransactionModules\v1\ReceiptVoucher\Providers;

use App\Modules\TransactionModules\v1\ReceiptVoucher\Contracts\ReceiptVoucherRepositoryInterface;
use App\Modules\TransactionModules\v1\ReceiptVoucher\Contracts\ReceiptVoucherServiceInterface;
use App\Modules\TransactionModules\v1\ReceiptVoucher\Repositories\ReceiptVoucherRepository;
use App\Modules\TransactionModules\v1\ReceiptVoucher\Services\ReceiptVoucherService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ReceiptVoucherServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ReceiptVoucherServiceInterface::class, ReceiptVoucherService::class);
        $this->app->bind(ReceiptVoucherRepositoryInterface::class, ReceiptVoucherRepository::class);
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
