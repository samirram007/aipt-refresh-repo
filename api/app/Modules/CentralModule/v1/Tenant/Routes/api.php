<?php

use App\Modules\CentralModule\v1\Tenant\Controllers\Api\TenantAuthController;
use App\Modules\CentralModule\v1\Tenant\Controllers\Api\TenantController;
use App\Modules\CentralModule\v1\Tenant\Controllers\Api\TenantModuleController;
use App\Modules\CentralModule\v1\Tenant\Controllers\Api\TenantProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:tenant')->prefix('tenant')->group(function () {
    Route::get('modules', [TenantModuleController::class, 'index']);
    Route::patch('modules/{module}', [TenantModuleController::class, 'update']);

    Route::put('domain', [TenantProfileController::class, 'updateDomain']);
});

Route::prefix('tenants/auth')->group(function () {
    Route::post('login', [TenantAuthController::class, 'login']);
    Route::post('register', [TenantAuthController::class, 'register']);
    Route::post('logout', [TenantAuthController::class, 'logout'])->middleware('auth:tenant');
    Route::get('me', [TenantAuthController::class, 'me'])->middleware('auth:tenant');
});

Route::middleware('auth:platform')->group(function () {
    Route::get('tenants', [TenantController::class, 'index']);
    Route::get('tenants/{id}', [TenantController::class, 'show']);
});

Route::middleware(['auth:platform', 'platform.writer'])->group(function () {
    Route::post('tenants', [TenantController::class, 'store']);
    Route::put('tenants/{id}', [TenantController::class, 'update']);
    Route::patch('tenants/{id}', [TenantController::class, 'update']);
    Route::delete('tenants/{id}', [TenantController::class, 'destroy']);
});
