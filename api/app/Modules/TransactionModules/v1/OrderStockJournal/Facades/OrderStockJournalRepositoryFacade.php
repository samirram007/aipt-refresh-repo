<?php

namespace App\Modules\TransactionModules\v1\OrderStockJournal\Facades;

use App\Modules\TransactionModules\v1\OrderStockJournal\Contracts\OrderStockJournalRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class OrderStockJournalRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return OrderStockJournalRepositoryInterface::class;
    }
}
