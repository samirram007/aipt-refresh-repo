<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Facades;

use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherTypeCustomizationService;
use Illuminate\Support\Facades\Facade;

class VoucherTypeCustomizationFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherTypeCustomizationService::class;
    }
}
