<?php

use App\Modules\BaseModules\v1\TestItem\Controllers\Api\TestItemController;
use Illuminate\Support\Facades\Route;

Route::apiResource('test_items', TestItemController::class)->middleware(['jwt.cookies']);
