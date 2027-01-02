<?php

namespace App\Modules\BaseModules\v1\Holiday\Providers;

use App\Modules\BaseModules\v1\Holiday\Contracts\HolidayRepositoryInterface;
use App\Modules\BaseModules\v1\Holiday\Contracts\HolidayServiceInterface;
use App\Modules\BaseModules\v1\Holiday\Repositories\HolidayRepository;
use App\Modules\BaseModules\v1\Holiday\Services\HolidayService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class HolidayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HolidayServiceInterface::class, HolidayService::class);
        $this->app->bind(HolidayRepositoryInterface::class, HolidayRepository::class);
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
