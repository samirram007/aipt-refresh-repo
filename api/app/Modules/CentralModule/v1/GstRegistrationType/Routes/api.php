<?php

use App\Modules\CentralModule\v1\GstRegistrationType\Controllers\Api\GstRegistrationTypeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('gst_registration_types', GstRegistrationTypeController::class)->only(['index', 'show']);
Route::apiResource('gst_registration_types', GstRegistrationTypeController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
