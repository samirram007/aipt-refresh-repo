<?php

use App\Modules\TenantModules\v1\VoucherCategory\Controllers\Api\VoucherCategoryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('voucher_categories', VoucherCategoryController::class)->middleware(['jwt.cookies']);
