<?php

use App\Modules\BaseModules\v1\EmployeeGroup\Controllers\Api\EmployeeGroupController;
use Illuminate\Support\Facades\Route;

Route::apiResource('employee_groups', EmployeeGroupController::class)->middleware(['jwt.cookies']);
