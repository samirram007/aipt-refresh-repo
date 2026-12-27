<?php

use App\Modules\BaseModules\v1\RolePermission\Controllers\Api\RolePermissionController;
use Illuminate\Support\Facades\Route;

Route::apiResource('permissions', RolePermissionController::class)->middleware(['jwt.cookies']);
