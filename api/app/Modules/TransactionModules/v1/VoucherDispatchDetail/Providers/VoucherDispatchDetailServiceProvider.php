<?php

namespace App\Modules\TransactionModules\v1\VoucherDispatchDetail\Providers;

use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Contracts\VoucherDispatchDetailRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Contracts\VoucherDispatchDetailServiceInterface;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Repositories\VoucherDispatchDetailRepository;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Services\VoucherDispatchDetailService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherDispatchDetailServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherDispatchDetailServiceInterface::class, VoucherDispatchDetailService::class);
        $this->app->bind(VoucherDispatchDetailRepositoryInterface::class, VoucherDispatchDetailRepository::class);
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
