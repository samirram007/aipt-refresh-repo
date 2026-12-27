<?php

use App\Modules\TenantModules\v1\StockGroup\Controllers\Api\StockGroupController;
use Illuminate\Support\Facades\Route;

// Route::get('stock_groups', function ($request) {
//     dd($request->all());
// });
Route::apiResource('stock_groups', StockGroupController::class)->middleware(['jwt.cookies']);
