<?php

namespace App\Modules\BaseModules\v1\Shift\Providers;

use App\Modules\BaseModules\v1\Shift\Contracts\ShiftRepositoryInterface;
use App\Modules\BaseModules\v1\Shift\Contracts\ShiftServiceInterface;
use App\Modules\BaseModules\v1\Shift\Repositories\ShiftRepository;
use App\Modules\BaseModules\v1\Shift\Services\ShiftService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ShiftServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ShiftServiceInterface::class, ShiftService::class);
        $this->app->bind(ShiftRepositoryInterface::class, ShiftRepository::class);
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
