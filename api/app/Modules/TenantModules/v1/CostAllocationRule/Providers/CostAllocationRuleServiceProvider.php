<?php

namespace App\Modules\TenantModules\v1\CostAllocationRule\Providers;

use App\Modules\TenantModules\v1\CostAllocationRule\Contracts\CostAllocationRuleServiceInterface;
use App\Modules\TenantModules\v1\CostAllocationRule\Services\CostAllocationRuleService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CostAllocationRuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CostAllocationRuleServiceInterface::class, CostAllocationRuleService::class);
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
