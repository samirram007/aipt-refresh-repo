<?php

namespace App\Modules\TransactionModules\v1\Voucher\Facades;

use App\Modules\TransactionModules\v1\Voucher\Contracts\VoucherRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherRepositoryInterface::class;
    }
}
