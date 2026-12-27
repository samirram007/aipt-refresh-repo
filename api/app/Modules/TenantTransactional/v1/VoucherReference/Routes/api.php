<?php

use App\Modules\TenantTransactional\v1\VoucherReference\Controllers\Api\VoucherReferenceController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_references', VoucherReferenceController::class)->middleware(['jwt.cookies']);
