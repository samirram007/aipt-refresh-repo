<?php

namespace App\Modules\TransactionModules\v1\VoucherNo\Facades;

use App\Modules\TransactionModules\v1\VoucherNo\Contracts\VoucherNoRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherNoRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherNoRepositoryInterface::class;
    }
}
