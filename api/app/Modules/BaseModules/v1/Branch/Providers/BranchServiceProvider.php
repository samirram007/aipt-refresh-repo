<?php

namespace App\Modules\BaseModules\v1\Branch\Providers;

use App\Modules\BaseModules\v1\Branch\Contracts\BranchServiceInterface;
use App\Modules\BaseModules\v1\Branch\Services\BranchService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class BranchServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BranchServiceInterface::class, BranchService::class);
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
