<?php

namespace App\Traits;

trait Tenant
{
    protected static function bootTenant(): void
    {
        static::addGlobalScope('tenant', function ($builder) {
            $builder->connection('company');
        });
    }

    public function newBuilder($query = null)
    {
        if ($query) {
            return $query;
        }

        $connection = $this->getConnectionName() ?: 'company';

        return $this->newBaseQueryBuilder()->setConnection($connection);
    }
}
