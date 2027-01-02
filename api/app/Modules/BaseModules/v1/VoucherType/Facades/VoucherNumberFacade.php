<?php

namespace App\Modules\BaseModules\v1\VoucherType\Facades;

use App\Services\VoucherNumberService;
use Illuminate\Support\Facades\Facade;

class VoucherNumberFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherNumberService::class;
    }
}
