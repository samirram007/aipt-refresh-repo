<?php

use App\Modules\TenantTransactional\v1\VoucherEntry\Controllers\Api\VoucherEntryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_entries', VoucherEntryController::class)->middleware(['jwt.cookies']);
