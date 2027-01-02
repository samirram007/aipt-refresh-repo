<?php

namespace App\Modules\BaseModules\v1\TestItem\Providers;

use App\Modules\BaseModules\v1\TestItem\Contracts\TestItemRepositoryInterface;
use App\Modules\BaseModules\v1\TestItem\Contracts\TestItemServiceInterface;
use App\Modules\BaseModules\v1\TestItem\Repositories\TestItemRepository;
use App\Modules\BaseModules\v1\TestItem\Services\TestItemService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class TestItemServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TestItemServiceInterface::class, TestItemService::class);
        $this->app->bind(TestItemRepositoryInterface::class, TestItemRepository::class);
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
