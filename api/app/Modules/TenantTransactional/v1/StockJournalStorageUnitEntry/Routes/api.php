<?php

use App\Modules\TenantTransactional\v1\StockJournalStorageUnitEntry\Controllers\Api\StockJournalStorageUnitEntryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('stock_journal_storage_unit_entries', StockJournalStorageUnitEntryController::class)->middleware(['jwt.cookies']);
