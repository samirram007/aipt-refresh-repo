<?php

use App\Modules\BaseModules\v1\StockCategory\Controllers\Api\StockCategoryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_categories', StockCategoryController::class)->middleware(['jwt.cookies']);
