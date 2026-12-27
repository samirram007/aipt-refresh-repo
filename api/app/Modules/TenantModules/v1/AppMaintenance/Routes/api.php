<?php

use App\Modules\TenantModules\v1\AppMaintenance\Controllers\Api\AppMaintenanceController;
use Illuminate\Support\Facades\Route;

Route::apiResource('app_maintenances', AppMaintenanceController::class);

Route::post('swagger_generate', [AppMaintenanceController::class, 'swaggerGenerate']);
