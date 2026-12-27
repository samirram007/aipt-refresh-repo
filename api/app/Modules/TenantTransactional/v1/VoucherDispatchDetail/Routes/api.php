<?php

use App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Controllers\Api\VoucherDispatchDetailController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_dispatch_details', VoucherDispatchDetailController::class)->middleware(['jwt.cookies']);
