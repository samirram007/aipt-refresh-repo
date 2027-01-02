<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Facades;

use App\Modules\BaseModules\v1\VoucherClassification\Contracts\VoucherClassificationServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherClassificationFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherClassificationServiceInterface::class;
    }
}
