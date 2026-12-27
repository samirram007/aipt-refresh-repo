<?php

use App\Modules\TransactionModules\v1\StockJournalEntry\Controllers\Api\StockJournalEntryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_journal_entries', StockJournalEntryController::class)->middleware(['jwt.cookies']);
