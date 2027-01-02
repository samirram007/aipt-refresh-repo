<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Providers;

use App\Modules\BaseModules\v1\AccountLedger\Contracts\AccountLedgerRepositoryInterface;
use App\Modules\BaseModules\v1\AccountLedger\Contracts\AccountLedgerServiceInterface;
use App\Modules\BaseModules\v1\AccountLedger\Repositories\AccountLedgerRepository;
use App\Modules\BaseModules\v1\AccountLedger\Services\AccountLedgerService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AccountLedgerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AccountLedgerServiceInterface::class, AccountLedgerService::class);
        $this->app->bind(AccountLedgerRepositoryInterface::class, AccountLedgerRepository::class);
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
