<?php

use App\Modules\TenantTransactional\v1\OrderStockJournal\Controllers\Api\OrderStockJournalController;
use Illuminate\Support\Facades\Route;

Route::apiResource('order_stock_journals', OrderStockJournalController::class)->middleware(['jwt.cookies']);
