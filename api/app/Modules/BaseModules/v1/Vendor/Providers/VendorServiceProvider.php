<?php

namespace App\Modules\BaseModules\v1\Vendor\Providers;

use App\Modules\BaseModules\v1\Vendor\Contracts\VendorRepositoryInterface;
use App\Modules\BaseModules\v1\Vendor\Contracts\VendorServiceInterface;
use App\Modules\BaseModules\v1\Vendor\Repositories\VendorRepository;
use App\Modules\BaseModules\v1\Vendor\Services\VendorService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VendorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VendorServiceInterface::class, VendorService::class);
        $this->app->bind(VendorRepositoryInterface::class, VendorRepository::class);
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
