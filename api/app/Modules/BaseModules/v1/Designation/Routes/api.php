<?php

use App\Modules\BaseModules\v1\Designation\Controllers\Api\DesignationController;
use Illuminate\Support\Facades\Route;

Route::apiResource('designations', DesignationController::class)->middleware(['jwt.cookies']);
