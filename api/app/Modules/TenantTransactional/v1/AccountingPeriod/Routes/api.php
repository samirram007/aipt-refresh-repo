<?php

use App\Modules\TenantTransactional\v1\AccountingPeriod\Controllers\Api\AccountingPeriodController;
use Illuminate\Support\Facades\Route;

Route::apiResource('accounting_periods', AccountingPeriodController::class)->middleware(['jwt.cookies']);
