<?php

namespace App\Modules\CRMModule\v1\CRM;

use Illuminate\Support\Facades\Facade;

class CRMFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'crm.module.v1';
    }
}
