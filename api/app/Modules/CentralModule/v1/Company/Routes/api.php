<?php

use App\Modules\CentralModule\v1\Company\Controllers\Api\CompanyController;
use App\Modules\CentralModule\v1\Company\Controllers\Api\CompanyProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:jwt', 'context'])->prefix('api/v1/platform')->group(function () {
    Route::get('company', [CompanyProfileController::class, 'show']);

    Route::get('companies', [CompanyController::class, 'index']);
    Route::post('companies', [CompanyController::class, 'store']);
});
