<?php

use App\Modules\TransactionModules\v1\OrderJournal\Controllers\Api\OrderJournalController;
use Illuminate\Support\Facades\Route;

Route::apiResource('order_journals', OrderJournalController::class)->middleware(['jwt.cookies']);
