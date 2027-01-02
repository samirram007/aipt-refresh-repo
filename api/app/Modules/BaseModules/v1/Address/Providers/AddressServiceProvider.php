<?php

namespace App\Modules\BaseModules\v1\Address\Providers;

use App\Modules\BaseModules\v1\Address\Contracts\AddressRepositoryInterface;
use App\Modules\BaseModules\v1\Address\Contracts\AddressServiceInterface;
use App\Modules\BaseModules\v1\Address\Repositories\AddressRepository;
use App\Modules\BaseModules\v1\Address\Services\AddressService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AddressServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AddressServiceInterface::class, AddressService::class);
        $this->app->bind(AddressRepositoryInterface::class, AddressRepository::class);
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
