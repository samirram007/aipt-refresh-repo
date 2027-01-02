<?php

namespace App\Modules\BaseModules\v1\Vendor\Facades;

use App\Modules\BaseModules\v1\Vendor\Contracts\VendorRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VendorRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VendorRepositoryInterface::class;
    }
}
