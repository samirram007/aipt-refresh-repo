<?php

namespace App\Modules\BaseModules\v1\CostAllocationRule\Providers;

use App\Modules\BaseModules\v1\CostAllocationRule\Contracts\CostAllocationRuleRepositoryInterface;
use App\Modules\BaseModules\v1\CostAllocationRule\Contracts\CostAllocationRuleServiceInterface;
use App\Modules\BaseModules\v1\CostAllocationRule\Repositories\CostAllocationRuleRepository;
use App\Modules\BaseModules\v1\CostAllocationRule\Services\CostAllocationRuleService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CostAllocationRuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CostAllocationRuleServiceInterface::class, CostAllocationRuleService::class);
        $this->app->bind(CostAllocationRuleRepositoryInterface::class, CostAllocationRuleRepository::class);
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
