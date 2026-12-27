<?php

use App\Modules\CentralModule\v1\State\Controllers\Api\StateController;
use Illuminate\Support\Facades\Route;

Route::apiResource('states', StateController::class)->only(['index', 'show']);
Route::apiResource('states', StateController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
