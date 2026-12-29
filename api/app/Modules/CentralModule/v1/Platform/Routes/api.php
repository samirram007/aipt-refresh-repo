<?php

use App\Modules\CentralModule\v1\Company\Controller\Api\CompanyController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\PlatformCompanyController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\PlatformUserAdminController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\PlatformUserAuthController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\PlatformUserDashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1/platform/auth')->group(function () {
    Route::post('login', [PlatformUserAuthController::class, 'login']);

    Route::middleware('auth:platform')->group(function () {
        Route::get('me', [PlatformUserAuthController::class, 'me']);
        Route::post('refresh', [PlatformUserAuthController::class, 'refresh']);
        Route::post('logout', [PlatformUserAuthController::class, 'logout']);
    });
});

// Reads are open to every platform user (admin, developer, maintainer).
Route::middleware('auth:platform')->prefix('api/v1/platform/admin')->group(function () {
    Route::get('dashboard', [PlatformUserDashboardController::class, 'show']);

    Route::get('companies', [PlatformCompanyController::class, 'index']);
    Route::get('companies/{companyId}', [PlatformCompanyController::class, 'show']);

    Route::get('companies/{companyId}/sub-companies/{subCompanyId}/modules', [PlatformCompanyController::class, 'indexCompanyModules']);

    Route::get('admins', [PlatformUserAdminController::class, 'index']);
});

// Writes to central data need a platform admin or developer.
Route::middleware(['auth:platform', 'platform.writer'])->prefix('api/v1/platform/admin')->group(function () {
    Route::post('companies', [PlatformCompanyController::class, 'store']);
    Route::patch('companies/{companyId}', [PlatformCompanyController::class, 'update']);
    Route::delete('companies/{companyId}', [PlatformCompanyController::class, 'destroy']);

    Route::post('companies/{companyId}/sub-companies', [PlatformCompanyController::class, 'storeCompany']);
    Route::patch('companies/{companyId}/sub-companies/{subCompanyId}', [PlatformCompanyController::class, 'updateCompany']);
    Route::delete('companies/{companyId}/sub-companies/{subCompanyId}', [PlatformCompanyController::class, 'destroyCompany']);

    Route::post('companies/{companyId}/sub-companies/{subCompanyId}/fiscal-years', [PlatformCompanyController::class, 'storeFiscalYear']);
    Route::patch('companies/{companyId}/sub-companies/{subCompanyId}/fiscal-years/{fiscalYearId}', [PlatformCompanyController::class, 'updateFiscalYear']);

    Route::patch('companies/{companyId}/sub-companies/{subCompanyId}/modules/{module}', [PlatformCompanyController::class, 'updateCompanyModule']);

    Route::patch('companies/{companyId}/modules/{module}', [PlatformCompanyController::class, 'updateModule']);

    Route::post('admins', [PlatformUserAdminController::class, 'store']);
    Route::patch('admins/{adminId}', [PlatformUserAdminController::class, 'update']);
    Route::delete('admins/{adminId}', [PlatformUserAdminController::class, 'destroy']);
});

Route::middleware(['auth:jwt', 'context'])->prefix('api/v1/platform')->group(function () {
    Route::get('companies', [CompanyController::class, 'index']);
    Route::post('companies', [CompanyController::class, 'store']);
});
