<?php

use App\Modules\TenantTransactional\v1\Salary\Controllers\Api\SalaryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('salaries', SalaryController::class)->middleware(['jwt.cookies']);
