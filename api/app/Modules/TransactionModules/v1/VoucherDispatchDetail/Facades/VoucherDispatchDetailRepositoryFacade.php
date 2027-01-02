<?php

namespace App\Modules\TransactionModules\v1\VoucherDispatchDetail\Facades;

use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Contracts\VoucherDispatchDetailRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherDispatchDetailRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherDispatchDetailRepositoryInterface::class;
    }
}
