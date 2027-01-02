<?php

namespace App\Modules\TransactionModules\v1\ReceiptVoucher\Facades;

use App\Modules\TransactionModules\v1\ReceiptVoucher\Contracts\ReceiptVoucherServiceInterface;
use Illuminate\Support\Facades\Facade;

class ReceiptVoucherFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ReceiptVoucherServiceInterface::class;
    }
}
