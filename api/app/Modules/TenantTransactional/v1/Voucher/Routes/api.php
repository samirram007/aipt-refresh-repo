<?php

use App\Modules\TenantTransactional\v1\Voucher\Controllers\Api\VoucherController;
use Illuminate\Support\Facades\Route;

Route::apiResource('vouchers', VoucherController::class)->middleware(['jwt.cookies']);
// Route::get('vouchers', VoucherController::class)->middleware(['jwt.cookies']);
Route::get('vouchers/{id}/print', [VoucherController::class, 'print'])->middleware(['jwt.cookies']);
