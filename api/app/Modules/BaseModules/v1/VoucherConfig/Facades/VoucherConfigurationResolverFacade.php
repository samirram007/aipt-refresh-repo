<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Facades;

use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherConfigurationResolver;
use Illuminate\Support\Facades\Facade;

class VoucherConfigurationResolverFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherConfigurationResolver::class;
    }
}
