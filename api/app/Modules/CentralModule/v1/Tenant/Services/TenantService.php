<?php

namespace App\Modules\CentralModule\v1\Tenant\Services;

use App\Modules\CentralModule\v1\Tenant\Contracts\TenantServiceInterface;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;

class TenantService implements TenantServiceInterface
{
    public function allTenants()
    {
        return Tenant::query()->orderBy('name')->get();
    }

    public function getTenantById(string $tenantId): ?Tenant
    {
        return Tenant::query()->find($tenantId);
    }

    public function getTenantByDomain(string $domain): ?Tenant
    {
        return Tenant::query()->where('domain', $domain)->first();
    }

    public function createTenant(array $data): Tenant
    {
        return Tenant::query()->create($data);
    }

    public function updateTenant(string $tenantId, array $data): ?Tenant
    {
        $tenant = Tenant::query()->find($tenantId);

        if (! $tenant) {
            return null;
        }

        $tenant->update($data);

        return $tenant->fresh();
    }

    public function deleteTenant(string $tenantId): bool
    {
        $tenant = Tenant::query()->find($tenantId);

        return $tenant ? (bool) $tenant->delete() : false;
    }

    public function domainExists(string $domain): bool
    {
        return Tenant::query()->where('domain', $domain)->exists();
    }
}
