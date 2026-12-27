<?php

namespace App\Modules\TenantModules\v1\VoucherCategory\Providers;

use App\Modules\TenantModules\v1\VoucherCategory\Contracts\VoucherCategoryServiceInterface;
use App\Modules\TenantModules\v1\VoucherCategory\Services\VoucherCategoryService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherCategoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherCategoryServiceInterface::class, VoucherCategoryService::class);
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
