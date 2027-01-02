<?php

namespace App\Modules\BaseModules\v1\Post\Facades;

use App\Modules\BaseModules\v1\Post\Contracts\PostRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class PostRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PostRepositoryInterface::class;
    }
}
