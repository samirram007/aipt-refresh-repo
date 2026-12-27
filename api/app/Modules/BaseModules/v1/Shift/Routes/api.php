<?php

use App\Modules\BaseModules\v1\Shift\Controllers\Api\ShiftController;
use Illuminate\Support\Facades\Route;

Route::apiResource('shifts', ShiftController::class)->middleware(['jwt.cookies']);
