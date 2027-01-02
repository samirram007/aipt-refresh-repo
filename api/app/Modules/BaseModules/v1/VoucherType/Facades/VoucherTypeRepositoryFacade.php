<?php

namespace App\Modules\BaseModules\v1\VoucherType\Facades;

use App\Modules\BaseModules\v1\VoucherType\Contracts\VoucherTypeRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherTypeRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherTypeRepositoryInterface::class;
    }
}
