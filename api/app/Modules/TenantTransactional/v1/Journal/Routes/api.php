<?php

use App\Modules\TenantTransactional\v1\Journal\Controllers\Api\JournalController;
use Illuminate\Support\Facades\Route;

Route::apiResource('journals', JournalController::class);
