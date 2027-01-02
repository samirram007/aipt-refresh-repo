<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Facades;

use App\Modules\BaseModules\v1\AccountLedger\Contracts\AccountLedgerServiceInterface;
use Illuminate\Support\Facades\Facade;

class AccountLedgerFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AccountLedgerServiceInterface::class;
    }
}
