<?php

use App\Modules\TransactionModules\v1\VoucherEntry\Controllers\Api\VoucherEntryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['jwt.cookies'])->group(function () {
    Route::get('voucher_entries/balance', [VoucherEntryController::class, 'balance']);
    Route::apiResource('voucher_entries', VoucherEntryController::class);
});
