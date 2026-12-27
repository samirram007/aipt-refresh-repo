<?php

namespace App\Modules\TenantModules\v1\TestItem\Providers;

use App\Modules\TenantModules\v1\TestItem\Contracts\TestItemServiceInterface;
use App\Modules\TenantModules\v1\TestItem\Services\TestItemService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class TestItemServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TestItemServiceInterface::class, TestItemService::class);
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
