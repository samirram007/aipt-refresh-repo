<?php

use App\Modules\BaseModules\v1\Vendor\Controllers\Api\VendorController;
use Illuminate\Support\Facades\Route;

Route::apiResource('vendors', VendorController::class)->middleware(['jwt.cookies']);
