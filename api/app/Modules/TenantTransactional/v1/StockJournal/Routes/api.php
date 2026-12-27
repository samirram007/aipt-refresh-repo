<?php

use App\Modules\TenantTransactional\v1\StockJournal\Controllers\Api\StockJournalController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_journals', StockJournalController::class)->middleware(['jwt.cookies']);
