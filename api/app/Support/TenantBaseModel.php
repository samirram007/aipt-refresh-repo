<?php

namespace App\Support;

/**
 * Base for tenant master models. They live in the company database and use
 * the tenant connection selected from the request context.
 */
abstract class TenantBaseModel extends BaseModel
{
    protected $connection = 'company';

    protected function resolveDefaultConnection(): string
    {
        return 'company';
    }
}
