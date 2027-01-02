<?php

namespace App\Modules\TransactionModules\v1\VoucherReference\Facades;

use App\Modules\TransactionModules\v1\VoucherReference\Contracts\VoucherReferenceRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherReferenceRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherReferenceRepositoryInterface::class;
    }
}
