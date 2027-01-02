<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Facades;

use App\Modules\BaseModules\v1\VoucherConfig\Contracts\VoucherConfigRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherConfigRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherConfigRepositoryInterface::class;
    }
}
