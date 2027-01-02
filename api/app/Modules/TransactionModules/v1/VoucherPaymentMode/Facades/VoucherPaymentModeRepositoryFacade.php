<?php

namespace App\Modules\TransactionModules\v1\VoucherPaymentMode\Facades;

use App\Modules\TransactionModules\v1\VoucherPaymentMode\Contracts\VoucherPaymentModeRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherPaymentModeRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherPaymentModeRepositoryInterface::class;
    }
}
