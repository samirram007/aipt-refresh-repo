<?php

namespace App\Modules\BaseModules\v1\DocumentUser\Facades;

use App\Modules\BaseModules\v1\DocumentUser\Contracts\DocumentUserServiceInterface;
use Illuminate\Support\Facades\Facade;

class DocumentUserFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DocumentUserServiceInterface::class;
    }
}
