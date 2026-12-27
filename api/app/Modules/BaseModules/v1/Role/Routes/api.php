<?php

use App\Modules\BaseModules\v1\Role\Controllers\Api\RoleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('roles', RoleController::class)->middleware(['jwt.cookies']);
