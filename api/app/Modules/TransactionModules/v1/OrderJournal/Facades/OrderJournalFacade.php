<?php

namespace App\Modules\TransactionModules\v1\OrderJournal\Facades;

use App\Modules\TransactionModules\v1\OrderJournal\Contracts\OrderJournalServiceInterface;
use Illuminate\Support\Facades\Facade;

class OrderJournalFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return OrderJournalServiceInterface::class;
    }
}
