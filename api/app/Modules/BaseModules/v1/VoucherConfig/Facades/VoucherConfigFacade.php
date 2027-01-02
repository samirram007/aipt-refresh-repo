<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Facades;

use App\Modules\BaseModules\v1\VoucherConfig\Contracts\VoucherConfigServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherConfigFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherConfigServiceInterface::class;
    }
}
