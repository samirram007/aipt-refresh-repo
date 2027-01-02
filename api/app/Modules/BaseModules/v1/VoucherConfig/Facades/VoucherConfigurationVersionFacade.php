<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Facades;

use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherConfigurationVersionService;
use Illuminate\Support\Facades\Facade;

class VoucherConfigurationVersionFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherConfigurationVersionService::class;
    }
}
