<?php

use App\Modules\TenantModules\v1\UserFiscalYear\Controllers\Api\UserFiscalYearController;
use Illuminate\Support\Facades\Route;

Route::apiResource('user_fiscal_years', UserFiscalYearController::class)->middleware(['jwt.cookies']);

Route::post('/reporting_period', [UserFiscalYearController::class, 'saveReportingPeriod'])->middleware(['jwt.cookies']);
