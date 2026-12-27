<?php

use App\Modules\BaseModules\v1\SalaryComponent\Controllers\Api\SalaryComponentController;
use Illuminate\Support\Facades\Route;

Route::apiResource('salary_components', SalaryComponentController::class)->middleware(['jwt.cookies']);
