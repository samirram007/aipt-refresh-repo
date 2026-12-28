<?php

use App\Modules\CentralModule\v1\Platform\Controllers\Api\CompanyController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\CompanyProfileController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\DomainController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\PlatformUserAdminController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\PlatformUserAuthController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\PlatformUserCompanyController;
use App\Modules\CentralModule\v1\Platform\Controllers\Api\PlatformUserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('api/v1/platform/domains/check', [DomainController::class, 'check']);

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

    Route::get('companies', [PlatformUserCompanyController::class, 'index']);
    Route::get('companies/{companyId}', [PlatformUserCompanyController::class, 'show']);

    Route::get('companies/{companyId}/sub-companies/{subCompanyId}/users', [PlatformUserCompanyController::class, 'indexCompanyUsers']);
    Route::get('companies/{companyId}/sub-companies/{subCompanyId}/modules', [PlatformUserCompanyController::class, 'indexCompanyModules']);

    Route::get('admins', [PlatformUserAdminController::class, 'index']);
});

// Writes to central data need a platform admin or developer.
Route::middleware(['auth:platform', 'platform.writer'])->prefix('api/v1/platform/admin')->group(function () {
    Route::post('companies', [PlatformUserCompanyController::class, 'store']);
    Route::patch('companies/{companyId}', [PlatformUserCompanyController::class, 'update']);
    Route::delete('companies/{companyId}', [PlatformUserCompanyController::class, 'destroy']);

    Route::post('companies/{companyId}/domains', [PlatformUserCompanyController::class, 'storeDomain']);
    Route::delete('companies/{companyId}/domains/{domainId}', [PlatformUserCompanyController::class, 'destroyDomain']);

    Route::post('companies/{companyId}/sub-companies', [PlatformUserCompanyController::class, 'storeCompany']);
    Route::patch('companies/{companyId}/sub-companies/{subCompanyId}', [PlatformUserCompanyController::class, 'updateCompany']);
    Route::delete('companies/{companyId}/sub-companies/{subCompanyId}', [PlatformUserCompanyController::class, 'destroyCompany']);

    Route::post('companies/{companyId}/sub-companies/{subCompanyId}/subdomain', [PlatformUserCompanyController::class, 'storeCompanyDomain']);
    Route::delete('companies/{companyId}/sub-companies/{subCompanyId}/subdomains/{domainId}', [PlatformUserCompanyController::class, 'destroyCompanyDomain']);

    Route::post('companies/{companyId}/sub-companies/{subCompanyId}/users', [PlatformUserCompanyController::class, 'storeCompanyUser']);
    Route::delete('companies/{companyId}/sub-companies/{subCompanyId}/users/{userId}', [PlatformUserCompanyController::class, 'destroyCompanyUser']);

    Route::post('companies/{companyId}/sub-companies/{subCompanyId}/fiscal-years', [PlatformUserCompanyController::class, 'storeFiscalYear']);
    Route::patch('companies/{companyId}/sub-companies/{subCompanyId}/fiscal-years/{fiscalYearId}', [PlatformUserCompanyController::class, 'updateFiscalYear']);

    Route::patch('companies/{companyId}/sub-companies/{subCompanyId}/modules/{module}', [PlatformUserCompanyController::class, 'updateCompanyModule']);

    Route::patch('companies/{companyId}/modules/{module}', [PlatformUserCompanyController::class, 'updateModule']);

    Route::post('admins', [PlatformUserAdminController::class, 'store']);
    Route::patch('admins/{adminId}', [PlatformUserAdminController::class, 'update']);
    Route::delete('admins/{adminId}', [PlatformUserAdminController::class, 'destroy']);
});

Route::middleware(['auth:jwt', 'context'])->prefix('api/v1/platform')->group(function () {
    Route::get('company', [CompanyProfileController::class, 'show']);
    Route::get('domains', [DomainController::class, 'index']);
    Route::post('domains', [DomainController::class, 'store']);
    Route::delete('domains/{domainId}', [DomainController::class, 'destroy']);

    Route::get('companies', [CompanyController::class, 'index']);
    Route::post('companies', [CompanyController::class, 'store']);
});
