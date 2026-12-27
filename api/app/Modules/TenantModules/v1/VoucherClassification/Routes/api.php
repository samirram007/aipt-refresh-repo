<?php

use App\Modules\TenantModules\v1\VoucherClassification\Controllers\Api\VoucherClassificationController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_classifications', VoucherClassificationController::class)->middleware(['jwt.cookies']);
