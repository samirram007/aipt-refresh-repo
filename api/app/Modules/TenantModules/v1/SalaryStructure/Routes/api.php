<?php

use App\Modules\TenantModules\v1\SalaryStructure\Controllers\Api\SalaryStructureController;
use Illuminate\Support\Facades\Route;

Route::apiResource('salary_structures', SalaryStructureController::class)->middleware(['jwt.cookies']);
