<?php

use App\Modules\TenantModules\v1\Transporter\Controllers\Api\TransporterController;
use Illuminate\Support\Facades\Route;

Route::apiResource('transporters', TransporterController::class)->middleware(['jwt.cookies']);
