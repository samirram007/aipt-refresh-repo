<?php

use App\Modules\TenantModules\v1\Agent\Controllers\Api\AgentController;
use Illuminate\Support\Facades\Route;

Route::apiResource('agents', AgentController::class)->middleware(['jwt.cookies']);
