<?php

use App\Modules\TenantModules\v1\SalaryComponent\Controllers\Api\SalaryComponentController;
use Illuminate\Support\Facades\Route;

Route::apiResource('salary_components', SalaryComponentController::class)->middleware(['jwt.cookies']);
