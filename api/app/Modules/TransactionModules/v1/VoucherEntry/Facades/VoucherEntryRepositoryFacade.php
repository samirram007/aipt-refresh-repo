<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Facades;

use App\Modules\TransactionModules\v1\VoucherEntry\Contracts\VoucherEntryRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherEntryRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherEntryRepositoryInterface::class;
    }
}
