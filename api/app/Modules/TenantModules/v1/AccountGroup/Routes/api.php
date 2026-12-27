<?php

use App\Modules\TenantModules\v1\AccountGroup\Controllers\Api\AccountGroupController;
use Illuminate\Support\Facades\Route;

Route::apiResource('account_groups', AccountGroupController::class)->middleware(['jwt.cookies']);
Route::get('current_liability_groups', [AccountGroupController::class, 'current_liability_groups'])->middleware(['jwt.cookies']);
