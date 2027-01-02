<?php

namespace App\Modules\BaseModules\v1\Document\Facades;

use App\Modules\BaseModules\v1\Document\Contracts\DocumentServiceInterface;
use Illuminate\Support\Facades\Facade;

class DocumentFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DocumentServiceInterface::class;
    }
}
