<?php

namespace App\Modules\BaseModules\v1\Supplier\Facades;

use App\Modules\BaseModules\v1\Supplier\Contracts\SupplierServiceInterface;
use Illuminate\Support\Facades\Facade;

class SupplierFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SupplierServiceInterface::class;
    }
}
