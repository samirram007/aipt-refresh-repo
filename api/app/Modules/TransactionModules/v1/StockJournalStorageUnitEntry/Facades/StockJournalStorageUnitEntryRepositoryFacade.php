<?php

namespace App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Facades;

use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Contracts\StockJournalStorageUnitEntryRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockJournalStorageUnitEntryRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockJournalStorageUnitEntryRepositoryInterface::class;
    }
}
