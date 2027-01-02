<?php

namespace App\Modules\BaseModules\v1\Document\Facades;

use App\Modules\BaseModules\v1\Document\Contracts\DocumentRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DocumentRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DocumentRepositoryInterface::class;
    }
}
