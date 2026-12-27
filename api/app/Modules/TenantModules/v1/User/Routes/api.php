<?php

use App\Modules\TenantModules\v1\User\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('users', UserController::class)->middleware(['jwt.cookies']);
