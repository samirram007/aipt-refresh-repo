<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Providers;

use App\Modules\BaseModules\v1\VoucherClassification\Contracts\VoucherClassificationRepositoryInterface;
use App\Modules\BaseModules\v1\VoucherClassification\Contracts\VoucherClassificationServiceInterface;
use App\Modules\BaseModules\v1\VoucherClassification\Repositories\VoucherClassificationRepository;
use App\Modules\BaseModules\v1\VoucherClassification\Services\VoucherClassificationService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherClassificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherClassificationServiceInterface::class, VoucherClassificationService::class);
        $this->app->bind(VoucherClassificationRepositoryInterface::class, VoucherClassificationRepository::class);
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
