<?php

use App\Modules\CentralModule\v1\CompanyType\Controllers\Api\CompanyTypeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('company_types', CompanyTypeController::class)->only(['index', 'show']);
Route::apiResource('company_types', CompanyTypeController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
