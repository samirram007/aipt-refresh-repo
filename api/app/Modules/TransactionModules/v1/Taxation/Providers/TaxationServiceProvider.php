<?php

namespace App\Modules\TransactionModules\v1\Taxation\Providers;

use App\Modules\TransactionModules\v1\Taxation\Contracts\TaxationRepositoryInterface;
use App\Modules\TransactionModules\v1\Taxation\Contracts\TaxationServiceInterface;
use App\Modules\TransactionModules\v1\Taxation\Repositories\TaxationRepository;
use App\Modules\TransactionModules\v1\Taxation\Services\GstCalculatorService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class TaxationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TaxationServiceInterface::class, GstCalculatorService::class);
        $this->app->bind(TaxationRepositoryInterface::class, TaxationRepository::class);
    }

    public function boot(): void
    {
        Route::middleware('api')->prefix('api')->group(__DIR__.'/../Routes/api.php');
        Route::middleware('api')->prefix('api/v1')->group(__DIR__.'/../Routes/api.php');
    }
}
