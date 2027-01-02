<?php

namespace App\Modules\TransactionModules\v1\VoucherParty\Facades;

use App\Modules\TransactionModules\v1\VoucherParty\Contracts\VoucherPartyServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherPartyFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherPartyServiceInterface::class;
    }
}
