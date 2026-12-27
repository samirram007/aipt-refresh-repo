<?php

use App\Modules\TenantModules\v1\StockItemSerial\Controllers\Api\StockItemSerialController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_item_serials', StockItemSerialController::class)->middleware(['jwt.cookies']);
