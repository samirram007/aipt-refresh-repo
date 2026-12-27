<?php

namespace App\Modules\TenantModules\v1\AccountGroup\Providers;

use App\Modules\TenantModules\v1\AccountGroup\Contracts\AccountGroupServiceInterface;
use App\Modules\TenantModules\v1\AccountGroup\Services\AccountGroupService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AccountGroupServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AccountGroupServiceInterface::class, AccountGroupService::class);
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
