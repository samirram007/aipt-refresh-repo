<?php

use App\Modules\TenantModules\v1\Customer\Controllers\Api\CustomerController;
use Illuminate\Support\Facades\Route;

Route::apiResource('customers', CustomerController::class)->middleware(['jwt.cookies']);
