<?php

use App\Modules\CentralModule\v1\Company\Controllers\Api\CompanyController;
use App\Modules\CentralModule\v1\Company\Controllers\Api\CompanyDomainController;
use App\Modules\CentralModule\v1\Company\Controllers\Api\CompanyModuleController;
use App\Modules\CentralModule\v1\Company\Controllers\Api\CompanyProfileController;
use App\Modules\CentralModule\v1\Company\Controllers\Api\DatabaseBackupController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:tenant', 'context'])->prefix('api/v1/tenant')->group(function () {
    Route::get('company', [CompanyProfileController::class, 'show']);
});

Route::middleware(['auth:tenant', 'context'])->prefix('api/v1/company')->group(function () {
    Route::get('database/backups', [DatabaseBackupController::class, 'currentIndex']);
    Route::post('database/backups', [DatabaseBackupController::class, 'currentStore']);
    Route::post('database/backups/{backup}/restore', [DatabaseBackupController::class, 'currentRestore']);
    Route::get('database/backups/{backup}/download', [DatabaseBackupController::class, 'currentDownload']);
});

Route::middleware('auth:tenant')->prefix('api/v1/tenant')->group(function () {
    Route::get('companies', [CompanyController::class, 'index']);
    Route::post('companies', [CompanyController::class, 'store']);
    Route::patch('companies/{company}', [CompanyController::class, 'update']);
    Route::delete('companies/{company}', [CompanyController::class, 'destroy']);
    Route::post('companies/{company}/restore', [CompanyController::class, 'restore']);
    Route::post('companies/{company}/fiscal-years', [CompanyController::class, 'storeFiscalYear']);
    Route::post('companies/{company}/database', [CompanyController::class, 'startDatabase']);
    Route::patch('companies/{company}/database', [CompanyController::class, 'updateDatabase']);
    Route::delete('companies/{company}/database', [CompanyController::class, 'removeDatabase']);
    Route::get('companies/{company}/database/backups', [DatabaseBackupController::class, 'index']);
    Route::post('companies/{company}/database/backups', [DatabaseBackupController::class, 'store']);
    Route::post('companies/{company}/database/backups/{backup}/restore', [DatabaseBackupController::class, 'restore']);
    Route::get('companies/{company}/database/backups/{backup}/download', [DatabaseBackupController::class, 'download']);
    Route::get('companies/{company}/domains', [CompanyDomainController::class, 'index']);
    Route::post('companies/{company}/domains', [CompanyDomainController::class, 'store']);
    Route::delete('companies/{company}/domains/{domain}', [CompanyDomainController::class, 'destroy']);
    Route::get('companies/{company}/modules', [CompanyModuleController::class, 'index']);
    Route::patch('companies/{company}/modules/{module}', [CompanyModuleController::class, 'update']);
});
