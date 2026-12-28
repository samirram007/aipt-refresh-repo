<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use Illuminate\Database\Eloquent\Collection;

class DomainService
{
    public function listForTenant(string $tenantId): Collection
    {
        return TenantDomain::query()
            ->where('tenant_id', $tenantId)
            ->orderByDesc('is_primary')
            ->orderBy('domain')
            ->get();
    }

    public function checkAvailability(string $domain): bool
    {
        $domain = strtolower(trim($domain));

        if ($domain === '') {
            return false;
        }

        return ! TenantDomain::query()->where('domain', $domain)->exists();
    }

    public function createForTenant(string $tenantId, string $domain): TenantDomain
    {
        $domain = strtolower(trim($domain));

        if (TenantDomain::query()->where('domain', $domain)->exists()) {
            abort(422, 'The domain has already been taken.');
        }

        $isPrimary = ! TenantDomain::query()
            ->where('tenant_id', $tenantId)
            ->exists();

        return TenantDomain::query()->create([
            'tenant_id' => $tenantId,
            'domain' => $domain,
            'is_primary' => $isPrimary,
            'status' => 'active',
            'verified_at' => now(),
        ]);
    }

    public function createForCompany(Company $organization, PlatformCompany $company, string $subdomain): TenantDomain
    {
        $subdomain = strtolower(trim($subdomain));

        if (! preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/', $subdomain)) {
            abort(422, 'The company subdomain is not valid.');
        }

        $primary = TenantDomain::query()
            ->where('tenant_id', $organization->id)
            ->where('is_primary', true)
            ->first();

        $baseDomain = $primary?->domain
            ?: $organization->subdomain.'.'.config('platform.domain', 'localhost');
        $domain = $subdomain.'.'.ltrim(strtolower($baseDomain), '.');

        if (TenantDomain::query()->where('domain', $domain)->exists()) {
            abort(422, 'The company subdomain has already been taken.');
        }

        return TenantDomain::query()->create([
            'tenant_id' => $organization->id,
            'company_id' => $company->id,
            'domain' => $domain,
            'is_primary' => false,
            'status' => 'active',
            'verified_at' => now(),
        ]);
    }

    public function deleteForCompany(Company $organization, PlatformCompany $company, string $domainId): bool
    {
        $domain = TenantDomain::query()
            ->where('tenant_id', $organization->id)
            ->where('company_id', $company->id)
            ->where('id', $domainId)
            ->first();

        if (! $domain) {
            abort(404, 'Company domain not found.');
        }

        return (bool) $domain->delete();
    }

    public function deleteForTenant(string $tenantId, string $domainId): bool
    {
        $domain = TenantDomain::query()
            ->where('tenant_id', $tenantId)
            ->where('id', $domainId)
            ->first();

        if (! $domain) {
            abort(404, 'Domain not found.');
        }

        if ($domain->is_primary) {
            abort(422, 'The primary domain cannot be deleted.');
        }

        return (bool) $domain->delete();
    }

    public function findByDomain(string $domain): ?TenantDomain
    {
        return TenantDomain::query()
            ->where('domain', strtolower($domain))
            ->where('status', 'active')
            ->first();
    }

    public function organizationForDomain(string $domain): ?Company
    {
        $tenantDomain = $this->findByDomain($domain);

        if (! $tenantDomain) {
            return null;
        }

        return Company::query()
            ->where('id', $tenantDomain->tenant_id)
            ->where('status', 'active')
            ->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(TenantDomain $domain): array
    {
        return [
            'id' => $domain->id,
            'organizationId' => $domain->tenant_id,
            'companyId' => $domain->company_id,
            'domain' => $domain->domain,
            'isPrimary' => (bool) $domain->is_primary,
            'status' => $domain->status,
            'verifiedAt' => $domain->verified_at?->toISOString(),
            'createdAt' => $domain->created_at?->toISOString(),
            'updatedAt' => $domain->updated_at?->toISOString(),
        ];
    }
}
