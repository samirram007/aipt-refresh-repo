<?php

namespace App\Modules\CentralModule\v1\Tenant\Contracts;

use App\Modules\CentralModule\v1\Tenant\Models\Tenant;

interface TenantServiceInterface
{
    public function getTenantById(string $tenantId): ?Tenant;

    public function getTenantByDomain(string $domain): ?Tenant;

    public function createTenant(array $data): Tenant;

    public function updateTenant(string $tenantId, array $data): ?Tenant;

    public function deleteTenant(string $tenantId): bool;

    public function allTenants();

    public function domainExists(string $domain): bool;
}
