<?php

use App\Modules\TenantModules\v1\Vehicle\Controllers\Api\VehicleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('vehicles', VehicleController::class)->middleware(['jwt.cookies']);
