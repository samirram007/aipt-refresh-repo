<?php

namespace App\Modules\CentralModule\v1\Language\Facades;

use App\Modules\CentralModule\v1\Language\Contracts\LanguageServiceInterface;
use Illuminate\Support\Facades\Facade;

class LanguageFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return LanguageServiceInterface::class;
    }
}
