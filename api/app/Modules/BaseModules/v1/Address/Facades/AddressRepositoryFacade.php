<?php

namespace App\Modules\BaseModules\v1\Address\Facades;

use App\Modules\BaseModules\v1\Address\Contracts\AddressRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class AddressRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AddressRepositoryInterface::class;
    }
}
