<?php

namespace App\Support;

/**
 * Base for models that read and write the central database: tenants,
 * companies, platform users, reference data and module activation.
 */
abstract class CentralBaseModel extends BaseModel
{
    protected $connection = 'central';

    protected function resolveDefaultConnection(): string
    {
        return 'central';
    }
}
