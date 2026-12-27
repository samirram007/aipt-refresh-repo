<?php

namespace App\Modules\CentralModule\v1\State\Providers;

use App\Modules\CentralModule\v1\State\Contracts\StateServiceInterface;
use App\Modules\CentralModule\v1\State\Services\StateService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StateServiceInterface::class, StateService::class);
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
