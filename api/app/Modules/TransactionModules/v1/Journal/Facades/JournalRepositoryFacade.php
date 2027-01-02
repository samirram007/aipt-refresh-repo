<?php

namespace App\Modules\TransactionModules\v1\Journal\Facades;

use App\Modules\TransactionModules\v1\Journal\Contracts\JournalRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class JournalRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return JournalRepositoryInterface::class;
    }
}
