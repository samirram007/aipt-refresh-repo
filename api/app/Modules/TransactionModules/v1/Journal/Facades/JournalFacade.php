<?php

namespace App\Modules\TransactionModules\v1\Journal\Facades;

use App\Modules\TransactionModules\v1\Journal\Contracts\JournalServiceInterface;
use Illuminate\Support\Facades\Facade;

class JournalFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return JournalServiceInterface::class;
    }
}
