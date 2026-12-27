<?php

use App\Modules\TenantModules\v1\Employee\Controllers\Api\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('employees', EmployeeController::class)->middleware(['jwt.cookies']);
