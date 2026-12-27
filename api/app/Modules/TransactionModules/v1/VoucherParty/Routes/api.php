<?php

use App\Modules\TransactionModules\v1\VoucherParty\Controllers\Api\VoucherPartyController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_parties', VoucherPartyController::class)->middleware(['jwt.cookies']);
