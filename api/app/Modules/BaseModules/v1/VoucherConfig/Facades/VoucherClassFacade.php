<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Facades;

use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherClassService;
use Illuminate\Support\Facades\Facade;

class VoucherClassFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherClassService::class;
    }
}
