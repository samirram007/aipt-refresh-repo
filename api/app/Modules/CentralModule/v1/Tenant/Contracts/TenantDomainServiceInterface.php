<?php

namespace App\Modules\CentralModule\v1\Tenant\Contracts;

use App\Modules\CentralModule\v1\Tenant\Models\TenantDomain;
use Illuminate\Support\Collection;

interface TenantDomainServiceInterface
{
    /**
     * @return Collection<int, TenantDomain>
     */
    public function listForTenant(string $tenantId): Collection;

    public function isAvailable(string $domain): bool;

    public function create(string $tenantId, string $domain): TenantDomain;

    public function delete(string $tenantId, string $domainId): bool;

    public function ensurePrimary(string $tenantId, string $domain): TenantDomain;
}
