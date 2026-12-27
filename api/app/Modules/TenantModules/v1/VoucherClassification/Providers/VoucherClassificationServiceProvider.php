<?php

namespace App\Modules\TenantModules\v1\VoucherClassification\Providers;

use App\Modules\TenantModules\v1\VoucherClassification\Contracts\VoucherClassificationServiceInterface;
use App\Modules\TenantModules\v1\VoucherClassification\Services\VoucherClassificationService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherClassificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherClassificationServiceInterface::class, VoucherClassificationService::class);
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
