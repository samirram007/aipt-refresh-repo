<?php

namespace App\Modules\TenantModules\v1\UniqueQuantityCode\Providers;

use App\Modules\TenantModules\v1\UniqueQuantityCode\Contracts\UniqueQuantityCodeServiceInterface;
use App\Modules\TenantModules\v1\UniqueQuantityCode\Services\UniqueQuantityCodeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class UniqueQuantityCodeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UniqueQuantityCodeServiceInterface::class, UniqueQuantityCodeService::class);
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
