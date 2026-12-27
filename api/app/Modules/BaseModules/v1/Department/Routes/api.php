<?php

use App\Modules\BaseModules\v1\Department\Controllers\Api\DepartmentController;
use Illuminate\Support\Facades\Route;

Route::apiResource('departments', DepartmentController::class)->middleware(['jwt.cookies']);
