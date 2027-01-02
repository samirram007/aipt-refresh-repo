<?php

use App\Modules\BaseModules\v1\VoucherClassification\Controllers\Api\VoucherClassificationController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_classifications', VoucherClassificationController::class)->middleware(['jwt.cookies']);
Route::get('voucher_classifications/{id}/ledgers', [VoucherClassificationController::class, 'ledgers'])->middleware(['jwt.cookies']);
