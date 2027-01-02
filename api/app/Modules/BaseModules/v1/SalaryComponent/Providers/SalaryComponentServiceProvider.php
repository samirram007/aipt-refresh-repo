<?php

namespace App\Modules\BaseModules\v1\SalaryComponent\Providers;

use App\Modules\BaseModules\v1\SalaryComponent\Contracts\SalaryComponentRepositoryInterface;
use App\Modules\BaseModules\v1\SalaryComponent\Contracts\SalaryComponentServiceInterface;
use App\Modules\BaseModules\v1\SalaryComponent\Repositories\SalaryComponentRepository;
use App\Modules\BaseModules\v1\SalaryComponent\Services\SalaryComponentService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SalaryComponentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SalaryComponentServiceInterface::class, SalaryComponentService::class);
        $this->app->bind(SalaryComponentRepositoryInterface::class, SalaryComponentRepository::class);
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
