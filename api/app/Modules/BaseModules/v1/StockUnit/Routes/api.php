<?php

use App\Modules\BaseModules\v1\StockUnit\Controllers\Api\StockUnitController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_units', StockUnitController::class)->middleware(['jwt.cookies']);
