<?php

namespace App\Modules\TransactionModules\v1\StockJournal\Facades;

use App\Modules\TransactionModules\v1\StockJournal\Contracts\StockJournalServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockJournalFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockJournalServiceInterface::class;
    }
}
