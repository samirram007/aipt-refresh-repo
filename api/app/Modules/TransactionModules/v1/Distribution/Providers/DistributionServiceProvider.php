<?php

namespace App\Modules\TransactionModules\v1\Distribution\Providers;

use App\Modules\TransactionModules\v1\Distribution\Contracts\DistributionRepositoryInterface;
use App\Modules\TransactionModules\v1\Distribution\Contracts\DistributionServiceInterface;
use App\Modules\TransactionModules\v1\Distribution\Repositories\DistributionRepository;
use App\Modules\TransactionModules\v1\Distribution\Services\PricingService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DistributionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DistributionServiceInterface::class, PricingService::class);
        $this->app->bind(DistributionRepositoryInterface::class, DistributionRepository::class);
    }

    public function boot(): void
    {
        Route::middleware('api')->prefix('api')->group(__DIR__.'/../Routes/api.php');
        Route::middleware('api')->prefix('api/v1')->group(__DIR__.'/../Routes/api.php');
    }
}
