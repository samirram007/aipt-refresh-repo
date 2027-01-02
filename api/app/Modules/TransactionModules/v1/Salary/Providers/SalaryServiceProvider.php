<?php

namespace App\Modules\TransactionModules\v1\Salary\Providers;

use App\Modules\TransactionModules\v1\Salary\Contracts\SalaryRepositoryInterface;
use App\Modules\TransactionModules\v1\Salary\Contracts\SalaryServiceInterface;
use App\Modules\TransactionModules\v1\Salary\Repositories\SalaryRepository;
use App\Modules\TransactionModules\v1\Salary\Services\SalaryService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SalaryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SalaryServiceInterface::class, SalaryService::class);
        $this->app->bind(SalaryRepositoryInterface::class, SalaryRepository::class);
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
