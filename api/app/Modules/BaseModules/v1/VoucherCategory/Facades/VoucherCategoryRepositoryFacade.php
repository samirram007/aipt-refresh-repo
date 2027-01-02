<?php

namespace App\Modules\BaseModules\v1\VoucherCategory\Facades;

use App\Modules\BaseModules\v1\VoucherCategory\Contracts\VoucherCategoryRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VoucherCategoryRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VoucherCategoryRepositoryInterface::class;
    }
}
