<?php

namespace App\Support;

abstract class CRMBaseModel extends BaseModel
{
    protected $connection = 'crm';

    protected function resolveDefaultConnection(): string
    {
        return 'crm';
    }
}
