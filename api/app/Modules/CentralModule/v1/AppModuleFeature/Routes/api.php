<?php

use App\Modules\CentralModule\v1\AppModuleFeature\Controllers\Api\AppModuleFeatureController;
use Illuminate\Support\Facades\Route;

Route::get('/role/{role_id}/module-features/{module_id}', [AppModuleFeatureController::class, 'getModuleFeaturesByRole'])->middleware(['jwt.cookies']);
Route::apiResource('app_module_features', AppModuleFeatureController::class)->only(['index', 'show']);
Route::apiResource('app_module_features', AppModuleFeatureController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
