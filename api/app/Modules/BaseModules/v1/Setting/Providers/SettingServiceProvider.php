<?php

namespace App\Modules\BaseModules\v1\Setting\Providers;

use App\Modules\BaseModules\v1\Setting\Contracts\SettingRepositoryInterface;
use App\Modules\BaseModules\v1\Setting\Contracts\SettingServiceInterface;
use App\Modules\BaseModules\v1\Setting\Repositories\SettingRepository;
use App\Modules\BaseModules\v1\Setting\Services\SettingService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SettingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SettingServiceInterface::class, SettingService::class);
        $this->app->bind(SettingRepositoryInterface::class, SettingRepository::class);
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
