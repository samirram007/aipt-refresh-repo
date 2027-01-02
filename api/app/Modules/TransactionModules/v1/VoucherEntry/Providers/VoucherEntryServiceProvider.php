<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Providers;

use App\Modules\TransactionModules\v1\VoucherEntry\Contracts\VoucherEntryRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherEntry\Contracts\VoucherEntryServiceInterface;
use App\Modules\TransactionModules\v1\VoucherEntry\Repositories\VoucherEntryRepository;
use App\Modules\TransactionModules\v1\VoucherEntry\Services\VoucherEntryService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherEntryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherEntryServiceInterface::class, VoucherEntryService::class);
        $this->app->bind(VoucherEntryRepositoryInterface::class, VoucherEntryRepository::class);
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
