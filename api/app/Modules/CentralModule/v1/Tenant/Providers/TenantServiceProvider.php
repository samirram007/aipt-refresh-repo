<?php

namespace App\Modules\CentralModule\v1\Tenant\Providers;

use App\Modules\CentralModule\v1\Tenant\Contracts\TenantAuthServiceInterface;
use App\Modules\CentralModule\v1\Tenant\Contracts\TenantDomainServiceInterface;
use App\Modules\CentralModule\v1\Tenant\Contracts\TenantServiceInterface;
use App\Modules\CentralModule\v1\Tenant\Services\TenantAuthService;
use App\Modules\CentralModule\v1\Tenant\Services\TenantDomainService;
use App\Modules\CentralModule\v1\Tenant\Services\TenantService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class TenantServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TenantServiceInterface::class, TenantService::class);
        $this->app->bind(TenantAuthServiceInterface::class, TenantAuthService::class);
        $this->app->bind(TenantDomainServiceInterface::class, TenantDomainService::class);
    }

    public function boot(): void
    {
        $this->loadRoutes();
    }

    private function loadRoutes(): void
    {
        Route::middleware('api')
            ->prefix('api/v1')
            ->group(__DIR__.'/../Routes/api.php');
    }
}
