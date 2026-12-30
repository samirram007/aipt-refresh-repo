<?php

use App\Modules\CentralModule\v1\Company\Controllers\Api\CompanyController;
use App\Modules\CentralModule\v1\Company\Controllers\Api\CompanyDomainController;
use App\Modules\CentralModule\v1\Company\Controllers\Api\CompanyProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:tenant', 'context'])->prefix('api/v1/tenant')->group(function () {
    Route::get('company', [CompanyProfileController::class, 'show']);
 
});

Route::middleware('auth:tenant')->prefix('api/v1/tenant')->group(function () {
    Route::get('companies', [CompanyController::class, 'index']);
    Route::post('companies', [CompanyController::class, 'store']);
});
