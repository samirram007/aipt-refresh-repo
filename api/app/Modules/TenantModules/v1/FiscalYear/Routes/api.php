<?php

use App\Modules\TenantModules\v1\FiscalYear\Controllers\Api\FiscalYearController;
use Illuminate\Support\Facades\Route;

Route::apiResource('fiscal_years', FiscalYearController::class)->middleware(['jwt.cookies']);

Route::get('fiscal_years/current', [FiscalYearController::class, 'getCurrentFiscalYear'])->middleware(['jwt.cookies']);
Route::get('fiscal_years/active', [FiscalYearController::class, 'getActiveFiscalYear'])->middleware(['jwt.cookies']);
