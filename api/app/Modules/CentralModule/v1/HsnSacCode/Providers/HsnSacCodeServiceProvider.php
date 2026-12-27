<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Providers;

use App\Modules\CentralModule\v1\HsnSacCode\Contracts\HsnSacCodeServiceInterface;
use App\Modules\CentralModule\v1\HsnSacCode\Services\HsnSacCodeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class HsnSacCodeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HsnSacCodeServiceInterface::class, HsnSacCodeService::class);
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
