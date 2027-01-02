<?php

namespace App\Modules\TransactionModules\v1\ReceiptVoucher\Facades;

use App\Modules\TransactionModules\v1\ReceiptVoucher\Contracts\ReceiptVoucherRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class ReceiptVoucherRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ReceiptVoucherRepositoryInterface::class;
    }
}
