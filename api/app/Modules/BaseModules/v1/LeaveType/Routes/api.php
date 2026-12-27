<?php

use App\Modules\BaseModules\v1\LeaveType\Controllers\Api\LeaveTypeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('leave_types', LeaveTypeController::class)->middleware(['jwt.cookies']);
