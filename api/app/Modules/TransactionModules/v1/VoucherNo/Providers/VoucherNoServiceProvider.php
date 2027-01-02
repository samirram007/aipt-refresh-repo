<?php

namespace App\Modules\TransactionModules\v1\VoucherNo\Providers;

use App\Modules\TransactionModules\v1\VoucherNo\Contracts\VoucherNoRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherNo\Contracts\VoucherNoServiceInterface;
use App\Modules\TransactionModules\v1\VoucherNo\Repositories\VoucherNoRepository;
use App\Modules\TransactionModules\v1\VoucherNo\Services\VoucherNoService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherNoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherNoServiceInterface::class, VoucherNoService::class);
        $this->app->bind(VoucherNoRepositoryInterface::class, VoucherNoRepository::class);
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
