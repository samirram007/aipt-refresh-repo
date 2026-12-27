<?php

use App\Modules\CentralModule\v1\UniqueQuantityCode\Controllers\Api\UniqueQuantityCodeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('unique_quantity_codes', UniqueQuantityCodeController::class)->middleware(['jwt.cookies']);
