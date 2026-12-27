<?php

use App\Modules\TenantModules\v1\Vendor\Controllers\Api\VendorController;
use Illuminate\Support\Facades\Route;

Route::apiResource('vendors', VendorController::class)->middleware(['jwt.cookies']);
