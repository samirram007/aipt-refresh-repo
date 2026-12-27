<?php

namespace App\Modules\TenantModules\v1\LeaveType\Providers;

use App\Modules\TenantModules\v1\LeaveType\Contracts\LeaveTypeServiceInterface;
use App\Modules\TenantModules\v1\LeaveType\Services\LeaveTypeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class LeaveTypeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LeaveTypeServiceInterface::class, LeaveTypeService::class);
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
