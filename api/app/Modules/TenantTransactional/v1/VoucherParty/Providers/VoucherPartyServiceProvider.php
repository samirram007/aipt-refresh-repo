<?php

namespace App\Modules\TenantTransactional\v1\VoucherParty\Providers;

use App\Modules\TenantTransactional\v1\VoucherParty\Contracts\VoucherPartyServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherParty\Services\VoucherPartyService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherPartyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherPartyServiceInterface::class, VoucherPartyService::class);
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
