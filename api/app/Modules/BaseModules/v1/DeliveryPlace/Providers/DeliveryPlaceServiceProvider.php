<?php

namespace App\Modules\BaseModules\v1\DeliveryPlace\Providers;

use App\Modules\BaseModules\v1\DeliveryPlace\Contracts\DeliveryPlaceRepositoryInterface;
use App\Modules\BaseModules\v1\DeliveryPlace\Contracts\DeliveryPlaceServiceInterface;
use App\Modules\BaseModules\v1\DeliveryPlace\Repositories\DeliveryPlaceRepository;
use App\Modules\BaseModules\v1\DeliveryPlace\Services\DeliveryPlaceService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DeliveryPlaceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DeliveryPlaceServiceInterface::class, DeliveryPlaceService::class);
        $this->app->bind(DeliveryPlaceRepositoryInterface::class, DeliveryPlaceRepository::class);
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
