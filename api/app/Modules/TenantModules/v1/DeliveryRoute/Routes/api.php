<?php

use App\Modules\TenantModules\v1\DeliveryRoute\Controllers\Api\DeliveryRouteController;
use Illuminate\Support\Facades\Route;

Route::apiResource('delivery_routes', DeliveryRouteController::class)->middleware(['jwt.cookies']);
