<?php

use App\Modules\BaseModules\v1\Supplier\Controllers\Api\SupplierController;
use Illuminate\Support\Facades\Route;

Route::apiResource('suppliers', SupplierController::class)->middleware(['jwt.cookies']);
