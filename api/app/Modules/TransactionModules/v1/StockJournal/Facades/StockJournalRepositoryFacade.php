<?php

namespace App\Modules\TransactionModules\v1\StockJournal\Facades;

use App\Modules\TransactionModules\v1\StockJournal\Contracts\StockJournalRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockJournalRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockJournalRepositoryInterface::class;
    }
}
