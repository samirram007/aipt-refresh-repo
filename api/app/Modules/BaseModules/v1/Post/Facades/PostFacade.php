<?php

namespace App\Modules\BaseModules\v1\Post\Facades;

use App\Modules\BaseModules\v1\Post\Contracts\PostServiceInterface;
use Illuminate\Support\Facades\Facade;

class PostFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PostServiceInterface::class;
    }
}
