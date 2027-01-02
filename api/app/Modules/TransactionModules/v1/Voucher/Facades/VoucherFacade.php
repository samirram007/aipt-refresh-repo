<?php

namespace App\Modules\TransactionModules\v1\Voucher\Facades;

use App\Modules\TransactionModules\v1\Voucher\Contracts\VoucherServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherServiceInterface::class;
    }
}
