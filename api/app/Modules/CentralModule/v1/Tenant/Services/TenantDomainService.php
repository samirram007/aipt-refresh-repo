<?php

namespace App\Modules\CentralModule\v1\Tenant\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Tenant\Contracts\TenantDomainServiceInterface;
use App\Modules\CentralModule\v1\Tenant\Models\TenantDomain;
use Illuminate\Support\Collection;

class TenantDomainService implements TenantDomainServiceInterface
{
    public function listForTenant(string $tenantId): Collection
    {
        return TenantDomain::query()
            ->where('tenant_id', $tenantId)
            ->orderByDesc('is_primary')
            ->orderBy('domain')
            ->get();
    }

    public function isAvailable(string $domain): bool
    {
        $domain = $this->normalize($domain);

        if ($domain === '') {
            return false;
        }

        if (TenantDomain::query()->where('domain', $domain)->exists()) {
            return false;
        }

        return ! Company::withTrashed()
            ->where('subdomain', $domain)
            ->orWhere('slug', $domain)
            ->exists();
    }

    public function create(string $tenantId, string $domain): TenantDomain
    {
        $domain = $this->normalize($domain);

        if (! $this->isAvailable($domain)) {
            abort(422, 'The domain has already been taken.');
        }

        return TenantDomain::query()->create([
            'tenant_id' => $tenantId,
            'domain' => $domain,
            'is_primary' => false,
            'status' => 'active',
        ]);
    }

    public function delete(string $tenantId, string $domainId): bool
    {
        $domain = TenantDomain::query()
            ->where('tenant_id', $tenantId)
            ->where('id', $domainId)
            ->first();

        if (! $domain) {
            return false;
        }

        if ($domain->is_primary) {
            abort(422, 'The primary domain cannot be deleted.');
        }

        return (bool) $domain->delete();
    }

    public function ensurePrimary(string $tenantId, string $domain): TenantDomain
    {
        $domain = $this->normalize($domain);

        $existing = TenantDomain::query()
            ->where('tenant_id', $tenantId)
            ->where('is_primary', true)
            ->first();

        if ($existing) {
            return $existing;
        }

        return TenantDomain::query()->firstOrCreate(
            ['domain' => $domain],
            [
                'tenant_id' => $tenantId,
                'is_primary' => true,
                'status' => 'active',
            ],
        );
    }

    private function normalize(string $domain): string
    {
        $domain = strtolower(trim($domain));
        $domain = (string) preg_replace('#^https?://#', '', $domain);
        $domain = rtrim(explode('/', $domain)[0], '.');

        return $domain;
    }
}
