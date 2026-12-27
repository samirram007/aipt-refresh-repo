<?php

use App\Modules\TenantModules\v1\VoucherType\Controllers\Api\VoucherTypeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_types', VoucherTypeController::class)
    ->middleware('jwt.cookies');
