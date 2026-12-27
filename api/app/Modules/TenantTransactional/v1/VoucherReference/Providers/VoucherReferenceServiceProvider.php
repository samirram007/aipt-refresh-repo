<?php

namespace App\Modules\TenantTransactional\v1\VoucherReference\Providers;

use App\Modules\TenantTransactional\v1\VoucherReference\Contracts\VoucherReferenceServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherReference\Services\VoucherReferenceService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherReferenceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherReferenceServiceInterface::class, VoucherReferenceService::class);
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
