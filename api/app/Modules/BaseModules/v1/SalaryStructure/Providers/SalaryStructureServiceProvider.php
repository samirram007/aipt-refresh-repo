<?php

namespace App\Modules\BaseModules\v1\SalaryStructure\Providers;

use App\Modules\BaseModules\v1\SalaryStructure\Contracts\SalaryStructureRepositoryInterface;
use App\Modules\BaseModules\v1\SalaryStructure\Contracts\SalaryStructureServiceInterface;
use App\Modules\BaseModules\v1\SalaryStructure\Repositories\SalaryStructureRepository;
use App\Modules\BaseModules\v1\SalaryStructure\Services\SalaryStructureService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SalaryStructureServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SalaryStructureServiceInterface::class, SalaryStructureService::class);
        $this->app->bind(SalaryStructureRepositoryInterface::class, SalaryStructureRepository::class);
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
