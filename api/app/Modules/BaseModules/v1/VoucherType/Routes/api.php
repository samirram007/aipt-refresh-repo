<?php

use App\Modules\BaseModules\v1\VoucherType\Controllers\Api\VoucherTypeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_types', VoucherTypeController::class)
    ->middleware('jwt.cookies');
Route::get('voucher_types/{id}/config', [VoucherTypeController::class, 'config'])
    ->middleware('jwt.cookies');
