<?php

namespace App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Facades;

use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Contracts\StockJournalStorageUnitEntryServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockJournalStorageUnitEntryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockJournalStorageUnitEntryServiceInterface::class;
    }
}
