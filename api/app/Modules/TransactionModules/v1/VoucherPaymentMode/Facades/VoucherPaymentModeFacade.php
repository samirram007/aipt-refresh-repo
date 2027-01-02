<?php

namespace App\Modules\TransactionModules\v1\VoucherPaymentMode\Facades;

use App\Modules\TransactionModules\v1\VoucherPaymentMode\Contracts\VoucherPaymentModeServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherPaymentModeFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherPaymentModeServiceInterface::class;
    }
}
