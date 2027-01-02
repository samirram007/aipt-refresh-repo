<?php

namespace App\Modules\BaseModules\v1\DocumentUser\Facades;

use App\Modules\BaseModules\v1\DocumentUser\Contracts\DocumentUserRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DocumentUserRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DocumentUserRepositoryInterface::class;
    }
}
