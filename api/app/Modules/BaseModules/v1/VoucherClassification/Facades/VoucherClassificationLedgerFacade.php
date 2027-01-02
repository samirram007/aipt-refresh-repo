<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Facades;

use App\Services\VoucherClassificationLedgerService;
use Illuminate\Support\Facades\Facade;

class VoucherClassificationLedgerFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherClassificationLedgerService::class;
    }
}
