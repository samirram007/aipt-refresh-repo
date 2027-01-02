<?php

namespace App\Modules\TransactionModules\v1\StockJournalEntry\Facades;

use App\Modules\TransactionModules\v1\StockJournalEntry\Contracts\StockJournalEntryServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockJournalEntryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockJournalEntryServiceInterface::class;
    }
}
