<?php

use App\Modules\TenantModules\v1\StockItem\Controllers\Api\ItemPriceController;
use App\Modules\TenantModules\v1\StockItem\Controllers\Api\StockItemController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_items', StockItemController::class)->middleware(['jwt.cookies']);
Route::get('purchasable_stock_items', [StockItemController::class, 'purchasable_stock_items'])->middleware(['jwt.cookies']);
Route::apiResource('item_prices', ItemPriceController::class)->middleware(['jwt.cookies']);
