<?php

use App\Modules\CentralModule\v1\Tenant\Controllers\Api\TenantAuthController;
use App\Modules\CentralModule\v1\Tenant\Controllers\Api\TenantController;
use App\Modules\CentralModule\v1\Tenant\Controllers\Api\TenantDomainController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:jwt', 'context'])->prefix('platform/domains')->group(function () {
    Route::get('/', [TenantDomainController::class, 'index']);
    Route::get('check', [TenantDomainController::class, 'check']);
    Route::post('/', [TenantDomainController::class, 'store']);
    Route::delete('{id}', [TenantDomainController::class, 'destroy']);
});

Route::prefix('tenant/auth')->group(function () {
    Route::post('login', [TenantAuthController::class, 'login']);
    Route::post('register', [TenantAuthController::class, 'register']);
    Route::post('logout', [TenantAuthController::class, 'logout'])->middleware('auth:jwt');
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
