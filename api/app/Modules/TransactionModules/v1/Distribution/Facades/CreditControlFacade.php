<?php

namespace App\Modules\TransactionModules\v1\Distribution\Facades;

use App\Modules\TransactionModules\v1\Distribution\Services\CreditControlService;
use Illuminate\Support\Facades\Facade;

class CreditControlFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CreditControlService::class;
    }
}
