<?php

use App\Modules\BaseModules\v1\UserRole\Controllers\Api\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('user_roles', UserRoleController::class)->middleware(['jwt.cookies']);
