<?php

namespace App\Modules\BaseModules\v1\VoucherType\Providers;

use App\Modules\BaseModules\v1\VoucherType\Contracts\VoucherTypeRepositoryInterface;
use App\Modules\BaseModules\v1\VoucherType\Contracts\VoucherTypeServiceInterface;
use App\Modules\BaseModules\v1\VoucherType\Repositories\VoucherTypeRepository;
use App\Modules\BaseModules\v1\VoucherType\Services\VoucherTypeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherTypeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherTypeServiceInterface::class, VoucherTypeService::class);
        $this->app->bind(VoucherTypeRepositoryInterface::class, VoucherTypeRepository::class);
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
