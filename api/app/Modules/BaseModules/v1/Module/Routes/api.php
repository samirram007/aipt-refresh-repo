<?php

use App\Modules\BaseModules\v1\Module\Controllers\Api\ModuleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('modules', ModuleController::class);
