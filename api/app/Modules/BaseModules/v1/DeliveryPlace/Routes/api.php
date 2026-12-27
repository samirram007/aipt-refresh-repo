<?php

use App\Modules\BaseModules\v1\DeliveryPlace\Controllers\Api\DeliveryPlaceController;
use Illuminate\Support\Facades\Route;

Route::apiResource('delivery_places', DeliveryPlaceController::class)->middleware(['jwt.cookies']);
