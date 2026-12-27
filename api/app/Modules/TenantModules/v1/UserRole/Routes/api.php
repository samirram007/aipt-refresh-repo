<?php

use App\Modules\TenantModules\v1\UserRole\Controllers\Api\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('user_roles', UserRoleController::class)->middleware(['jwt.cookies']);
