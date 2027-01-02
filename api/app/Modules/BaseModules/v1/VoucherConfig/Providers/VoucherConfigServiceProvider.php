<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Providers;

use App\Modules\BaseModules\v1\VoucherConfig\Contracts\VoucherConfigRepositoryInterface;
use App\Modules\BaseModules\v1\VoucherConfig\Contracts\VoucherConfigServiceInterface;
use App\Modules\BaseModules\v1\VoucherConfig\Controllers\Api\VoucherConfigController;
use App\Modules\BaseModules\v1\VoucherConfig\Repositories\VoucherConfigRepository;
use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherClassService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class VoucherConfigServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(VoucherConfigServiceInterface::class, VoucherClassService::class);
        $this->app->bind(VoucherConfigRepositoryInterface::class, VoucherConfigRepository::class);
    }

    public function boot(): void
    {
        Route::middleware('api')
            ->prefix('api/v1')
            ->group(__DIR__.'/../Routes/api.php');

        Route::middleware('jwt.cookies')
            ->prefix('api/v1')
            ->group(function () {
                Route::get('voucher_classes', [VoucherConfigController::class, 'indexAllClasses']);
                Route::post('voucher_classes', [VoucherConfigController::class, 'storeClassGeneric']);
                Route::get('voucher_classes/{classId}', [VoucherConfigController::class, 'showClass']);
                Route::put('voucher_classes/{classId}', [VoucherConfigController::class, 'updateClass']);
                Route::delete('voucher_classes/{classId}', [VoucherConfigController::class, 'deleteClass']);
            });
    }
}
