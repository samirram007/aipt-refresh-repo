<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Facades;

use App\Modules\BaseModules\v1\VoucherClassification\Contracts\VoucherClassificationRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherClassificationRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherClassificationRepositoryInterface::class;
    }
}
