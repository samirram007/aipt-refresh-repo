<?php

use App\Modules\TenantModules\v1\CostCenter\Controllers\Api\CostCenterController;
use Illuminate\Support\Facades\Route;

Route::apiResource('cost_centers', CostCenterController::class)->middleware(['jwt.cookies']);
