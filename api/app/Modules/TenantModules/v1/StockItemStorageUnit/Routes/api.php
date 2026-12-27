<?php

use App\Modules\TenantModules\v1\StockItemStorageUnit\Controllers\Api\StockItemStorageUnitController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_item_storage_units', StockItemStorageUnitController::class)->middleware(['jwt.cookies']);
