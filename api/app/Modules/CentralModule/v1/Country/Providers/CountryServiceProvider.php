<?php

namespace App\Modules\CentralModule\v1\Country\Providers;

use App\Modules\CentralModule\v1\Country\Contracts\CountryServiceInterface;
use App\Modules\CentralModule\v1\Country\Services\CountryService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CountryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CountryServiceInterface::class, CountryService::class);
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
