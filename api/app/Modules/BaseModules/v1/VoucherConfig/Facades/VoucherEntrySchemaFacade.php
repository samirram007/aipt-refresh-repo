<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Facades;

use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherEntrySchemaService;
use Illuminate\Support\Facades\Facade;

class VoucherEntrySchemaFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherEntrySchemaService::class;
    }
}
