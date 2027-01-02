<?php

namespace App\Modules\TransactionModules\v1\StockJournalEntry\Facades;

use App\Modules\TransactionModules\v1\StockJournalEntry\Contracts\StockJournalEntryRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockJournalEntryRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockJournalEntryRepositoryInterface::class;
    }
}
