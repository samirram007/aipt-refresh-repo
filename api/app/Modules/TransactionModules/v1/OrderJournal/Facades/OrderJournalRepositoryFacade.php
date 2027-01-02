<?php

namespace App\Modules\TransactionModules\v1\OrderJournal\Facades;

use App\Modules\TransactionModules\v1\OrderJournal\Contracts\OrderJournalRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class OrderJournalRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return OrderJournalRepositoryInterface::class;
    }
}
