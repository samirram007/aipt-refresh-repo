<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Facades;

use App\Modules\BaseModules\v1\AccountLedger\Contracts\AccountLedgerRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class AccountLedgerRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AccountLedgerRepositoryInterface::class;
    }
}
