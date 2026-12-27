<?php

use App\Modules\TenantModules\v1\Setting\Controllers\Api\SettingController;
use Illuminate\Support\Facades\Route;

Route::apiResource('settings', SettingController::class);
