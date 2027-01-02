<?php

namespace App\Modules\TransactionModules\v1\OrderStockJournal\Facades;

use App\Modules\TransactionModules\v1\OrderStockJournal\Contracts\OrderStockJournalServiceInterface;
use Illuminate\Support\Facades\Facade;

class OrderStockJournalFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return OrderStockJournalServiceInterface::class;
    }
}
