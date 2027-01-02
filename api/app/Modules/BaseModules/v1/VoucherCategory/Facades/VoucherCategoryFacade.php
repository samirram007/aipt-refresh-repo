<?php

namespace App\Modules\BaseModules\v1\VoucherCategory\Facades;

use App\Modules\BaseModules\v1\VoucherCategory\Contracts\VoucherCategoryServiceInterface;
use Illuminate\Support\Facades\Facade;

class VoucherCategoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherCategoryServiceInterface::class;
    }
}
