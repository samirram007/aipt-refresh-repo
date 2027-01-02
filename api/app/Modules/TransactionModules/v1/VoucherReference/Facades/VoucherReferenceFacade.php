<?php

namespace App\Modules\TransactionModules\v1\VoucherReference\Facades;

use App\Modules\TransactionModules\v1\VoucherReference\Contracts\VoucherReferenceServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherReferenceFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherReferenceServiceInterface::class;
    }
}
