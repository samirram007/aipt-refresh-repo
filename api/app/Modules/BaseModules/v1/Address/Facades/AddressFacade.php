<?php

namespace App\Modules\BaseModules\v1\Address\Facades;

use App\Modules\BaseModules\v1\Address\Contracts\AddressServiceInterface;
use Illuminate\Support\Facades\Facade;

class AddressFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AddressServiceInterface::class;
    }
}
