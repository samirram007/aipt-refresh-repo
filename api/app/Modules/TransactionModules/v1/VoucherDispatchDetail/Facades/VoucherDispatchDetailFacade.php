<?php

namespace App\Modules\TransactionModules\v1\VoucherDispatchDetail\Facades;

use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Contracts\VoucherDispatchDetailServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherDispatchDetailFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherDispatchDetailServiceInterface::class;
    }
}
