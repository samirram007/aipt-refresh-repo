<?php

use App\Modules\TenantModules\v1\StockItemPrice\Controllers\Api\StockItemPriceController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_item_prices', StockItemPriceController::class)->middleware(['jwt.cookies']);
