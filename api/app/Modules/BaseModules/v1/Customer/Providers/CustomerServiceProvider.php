<?php

namespace App\Modules\BaseModules\v1\Customer\Providers;

use App\Modules\BaseModules\v1\Customer\Contracts\CustomerRepositoryInterface;
use App\Modules\BaseModules\v1\Customer\Contracts\CustomerServiceInterface;
use App\Modules\BaseModules\v1\Customer\Repositories\CustomerRepository;
use App\Modules\BaseModules\v1\Customer\Services\CustomerService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CustomerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CustomerServiceInterface::class, CustomerService::class);
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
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
