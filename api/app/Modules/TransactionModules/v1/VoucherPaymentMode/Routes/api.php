<?php

use App\Modules\TransactionModules\v1\VoucherPaymentMode\Controllers\Api\VoucherPaymentModeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_payment_modes', VoucherPaymentModeController::class)->middleware(['jwt.cookies']);
