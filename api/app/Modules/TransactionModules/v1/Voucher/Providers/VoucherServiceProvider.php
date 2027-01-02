<?php

namespace App\Modules\TransactionModules\v1\Voucher\Providers;

use App\Modules\TransactionModules\v1\Voucher\Contracts\VoucherRepositoryInterface;
use App\Modules\TransactionModules\v1\Voucher\Contracts\VoucherServiceInterface;
use App\Modules\TransactionModules\v1\Voucher\Repositories\VoucherRepository;
use App\Modules\TransactionModules\v1\Voucher\Services\VoucherService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherServiceInterface::class, VoucherService::class);
        $this->app->bind(VoucherRepositoryInterface::class, VoucherRepository::class);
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
