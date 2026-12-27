<?php

use App\Modules\TenantModules\v1\StockItemBrand\Controllers\Api\StockItemBrandController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_item_brands', StockItemBrandController::class)->middleware(['jwt.cookies']);
