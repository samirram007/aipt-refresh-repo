<?php

use App\Modules\CentralModule\v1\AppModule\Controllers\Api\AppModuleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('app_modules', AppModuleController::class)->only(['index', 'show']);
Route::apiResource('app_modules', AppModuleController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
