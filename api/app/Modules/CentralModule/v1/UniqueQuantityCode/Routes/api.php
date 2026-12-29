<?php

use App\Modules\CentralModule\v1\UniqueQuantityCode\Controllers\Api\UniqueQuantityCodeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('unique_quantity_codes', UniqueQuantityCodeController::class)->only(['index', 'show']);
Route::apiResource('unique_quantity_codes', UniqueQuantityCodeController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
