<?php

use App\Modules\BaseModules\v1\CostCategory\Controllers\Api\CostCategoryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('cost_categories', CostCategoryController::class)->middleware(['jwt.cookies']);
