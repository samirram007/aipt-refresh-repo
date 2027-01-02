<?php

namespace App\Modules\TransactionModules\v1\Payroll\Providers;

use App\Modules\TransactionModules\v1\Payroll\Contracts\PayrollRepositoryInterface;
use App\Modules\TransactionModules\v1\Payroll\Contracts\PayrollServiceInterface;
use App\Modules\TransactionModules\v1\Payroll\Repositories\PayrollRepository;
use App\Modules\TransactionModules\v1\Payroll\Services\PayrollRunService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class PayrollServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PayrollServiceInterface::class, PayrollRunService::class);
        $this->app->bind(PayrollRepositoryInterface::class, PayrollRepository::class);
    }

    public function boot(): void
    {
        Route::middleware('api')->prefix('api')->group(__DIR__.'/../Routes/api.php');
        Route::middleware('api')->prefix('api/v1')->group(__DIR__.'/../Routes/api.php');
    }
}
