<?php

use App\Modules\BaseModules\v1\Grade\Controllers\Api\GradeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('grades', GradeController::class)->middleware(['jwt.cookies']);
