<?php

use App\Modules\TenantTransactional\v1\ReceiptVoucher\Controllers\Api\ReceiptVoucherController;
use Illuminate\Support\Facades\Route;

Route::apiResource('receipt_vouchers', ReceiptVoucherController::class)->middleware(['jwt.cookies']);

Route::get('freight_receipt_vouchers/{freight_id}', [ReceiptVoucherController::class, 'freightReceiptVouchers'])
    ->middleware(['jwt.cookies']);

Route::post('freight_receipt_vouchers', [ReceiptVoucherController::class, 'storeFreightReceiptVoucher'])
    ->middleware(['jwt.cookies']);
