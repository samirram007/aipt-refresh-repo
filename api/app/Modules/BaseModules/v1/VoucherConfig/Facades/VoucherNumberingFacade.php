<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Facades;

use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherNumberingService;
use Illuminate\Support\Facades\Facade;

class VoucherNumberingFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherNumberingService::class;
    }
}
