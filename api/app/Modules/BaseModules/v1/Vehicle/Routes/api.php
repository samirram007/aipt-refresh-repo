<?php

use App\Modules\BaseModules\v1\Vehicle\Controllers\Api\VehicleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('vehicles', VehicleController::class)->middleware(['jwt.cookies']);
