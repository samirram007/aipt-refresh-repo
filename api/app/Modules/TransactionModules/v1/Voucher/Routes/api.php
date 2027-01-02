<?php

use App\Modules\TransactionModules\v1\Voucher\Controllers\Api\VoucherController;
use Illuminate\Support\Facades\Route;

Route::middleware(['jwt.cookies'])->group(function () {
    Route::get('stock-movements', [VoucherController::class, 'stockMovements']);
    Route::get('vouchers/opening-stock/voucher-type', [VoucherController::class, 'openingStockVoucherType']);
    Route::get('vouchers/opening-stock/status', [VoucherController::class, 'openingStockStatus']);
    Route::get('vouchers/opening-stock/previous-year-closing', [VoucherController::class, 'previousYearClosingStock']);
});
Route::apiResource('vouchers', VoucherController::class)->middleware(['jwt.cookies']);
// Route::get('vouchers', VoucherController::class)->middleware(['jwt.cookies']);
Route::get('vouchers/{id}/print', [VoucherController::class, 'print'])->middleware(['jwt.cookies']);
