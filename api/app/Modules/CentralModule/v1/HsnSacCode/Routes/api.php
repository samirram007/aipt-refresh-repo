<?php

use App\Modules\CentralModule\v1\HsnSacCode\Controllers\Api\HsnSacCodeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('hsn_sac_codes', HsnSacCodeController::class)->only(['index', 'show']);
Route::apiResource('hsn_sac_codes', HsnSacCodeController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
