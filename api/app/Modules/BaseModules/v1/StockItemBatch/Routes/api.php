<?php

use App\Modules\BaseModules\v1\StockItemBatch\Controllers\Api\StockItemBatchController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_item_batches', StockItemBatchController::class)->middleware(['jwt.cookies']);
