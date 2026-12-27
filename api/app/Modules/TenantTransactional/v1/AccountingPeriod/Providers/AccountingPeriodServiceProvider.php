<?php

namespace App\Modules\TenantTransactional\v1\AccountingPeriod\Providers;

use App\Modules\TenantTransactional\v1\AccountingPeriod\Contracts\AccountingPeriodServiceInterface;
use App\Modules\TenantTransactional\v1\AccountingPeriod\Services\AccountingPeriodService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AccountingPeriodServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AccountingPeriodServiceInterface::class, AccountingPeriodService::class);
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
