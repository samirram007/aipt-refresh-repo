<?php

use App\Modules\TenantModules\v1\DeliveryVehicle\Controllers\Api\DeliveryVehicleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('delivery_vehicles', DeliveryVehicleController::class)->middleware(['jwt.cookies']);

// Route::get('delivery_vehicles', function () {
//     dd('route works...');
// });
