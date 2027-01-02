<?php

namespace App\Modules\TransactionModules\v1\VoucherParty\Facades;

use App\Modules\TransactionModules\v1\VoucherParty\Contracts\VoucherPartyRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherPartyRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherPartyRepositoryInterface::class;
    }
}
