<?php

use App\Modules\TenantModules\v1\Supplier\Controllers\Api\SupplierController;
use Illuminate\Support\Facades\Route;

Route::apiResource('suppliers', SupplierController::class)->middleware(['jwt.cookies']);
