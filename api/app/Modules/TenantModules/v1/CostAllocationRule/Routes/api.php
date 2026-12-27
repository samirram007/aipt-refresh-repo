<?php

use App\Modules\TenantModules\v1\CostAllocationRule\Controllers\Api\CostAllocationRuleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('cost_allocation_rules', CostAllocationRuleController::class)->middleware(['jwt.cookies']);
