<?php

namespace App\Modules\BaseModules\v1\Vendor\Facades;

use App\Modules\BaseModules\v1\Vendor\Contracts\VendorServiceInterface;
use Illuminate\Support\Facades\Facade;

class VendorFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VendorServiceInterface::class;
    }
}
