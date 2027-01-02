<?php

namespace App\Modules\TransactionModules\v1\VoucherNo\Facades;

use App\Modules\TransactionModules\v1\VoucherNo\Contracts\VoucherNoServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherNoFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherNoServiceInterface::class;
    }
}
