<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Facades;

use App\Modules\TransactionModules\v1\VoucherEntry\Contracts\VoucherEntryServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherEntryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherEntryServiceInterface::class;
    }
}
