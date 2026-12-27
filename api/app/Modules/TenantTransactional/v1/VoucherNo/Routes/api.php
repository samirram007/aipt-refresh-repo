<?php

use App\Modules\TenantTransactional\v1\VoucherNo\Controllers\Api\VoucherNoController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_nos', VoucherNoController::class)->middleware(['jwt.cookies']);
Route::post('voucher_nos/get_voucher_no', [VoucherNoController::class, 'getVoucherNo'])->middleware(['jwt.cookies']);
