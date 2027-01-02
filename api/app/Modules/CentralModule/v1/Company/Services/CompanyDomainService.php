<?php

namespace App\Modules\CentralModule\v1\Company\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use Illuminate\Support\Str;

/**
 * Domain rules:
 * - Tenant domain lives in tenants.domain (one per tenant).
 * - Company domain lives in companies.domain (one per company).
 * - A company domain must be a subdomain of the tenant domain.
 * - Every domain is unique across tenants and companies.
 */
class CompanyDomainService
{
    public function normalize(string $domain): string
    {
        $domain = strtolower(trim($domain));
        $domain = (string) preg_replace('#^https?://#', '', $domain);
        $domain = rtrim(explode('/', $domain)[0], '.');

        return $domain;
    }

    public function assertValidDomain(string $domain): void
    {
        if (! preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/', $domain)) {
            abort(422, 'Enter a valid domain, for example portal.example.com.');
        }
    }

    public function isAvailable(string $domain, ?string $ignoreTenantId = null, ?string $ignoreCompanyId = null): bool
    {
        $domain = $this->normalize($domain);

        if ($domain === '') {
            return false;
        }

        $tenantQuery = Tenant::query()->where('domain', $domain);

        if ($ignoreTenantId !== null && $ignoreTenantId !== '') {
            $tenantQuery->where('id', '!=', $ignoreTenantId);
        }

        if ($tenantQuery->exists()) {
            return false;
        }

        $companyQuery = Company::withTrashed()->where('domain', $domain);

        if ($ignoreCompanyId !== null && $ignoreCompanyId !== '') {
            $companyQuery->where('id', '!=', $ignoreCompanyId);
        }

        return ! $companyQuery->exists();
    }

    public function tenantDomainFor(Company $tenant): ?string
    {
        if ($tenant->domain) {
            $normalized = $this->normalize((string) $tenant->domain);

            if ($normalized !== '') {
                return $normalized;
            }
        }

        if ($tenant->tenant_id) {
            $domain = Tenant::query()->whereKey($tenant->tenant_id)->value('domain');

            if ($domain) {
                return $this->normalize((string) $domain);
            }
        }

        $domain = Tenant::query()->where('domain', $tenant->subdomain)->value('domain');

        if ($domain) {
            return $this->normalize((string) $domain);
        }

        $domain = Tenant::query()->where('domain', $tenant->slug)->value('domain');

        return $domain ? $this->normalize((string) $domain) : null;
    }

    public function validateCompanyDomain(Company $tenant, ?string $domain, ?string $ignoreCompanyId = null): string
    {
        $domain = $this->normalize((string) $domain);

        if ($domain === '') {
            abort(422, 'The company domain field is required.');
        }

        $this->assertValidDomain($domain);

        $tenantDomain = $this->tenantDomainFor($tenant);

        if (! $tenantDomain) {
            abort(422, 'Set the tenant domain before creating a company.');
        }

        $suffix = '.'.$tenantDomain;

        if ($domain === $tenantDomain || ! str_ends_with($domain, $suffix)) {
            abort(422, "The company domain must be a subdomain of the tenant domain ({$tenantDomain}).");
        }

        if (! $this->isAvailable($domain, null, $ignoreCompanyId)) {
            abort(422, 'The domain has already been taken.');
        }

        return $domain;
    }

    public function defaultCompanyDomain(Company $tenant, string $companySubdomain): string
    {
        $tenantDomain = $this->tenantDomainFor($tenant);

        if (! $tenantDomain) {
            abort(422, 'Set the tenant domain before creating a company.');
        }

        return Str::lower(trim($companySubdomain)).'.'.$tenantDomain;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function companyDomainsPayload(Company $company): array
    {
        if (! $company->domain) {
            return [];
        }

        return [[
            'id' => $company->id,
            'tenantId' => $company->tenant_id,
            'domain' => $company->domain,
            'isPrimary' => true,
            'status' => $company->status ?: 'active',
            'verifiedAt' => null,
            'createdAt' => $company->created_at?->toISOString(),
            'updatedAt' => $company->updated_at?->toISOString(),
        ]];
    }

    /**
     * @return array<string, mixed>
     */
    public function tenantDomainPayload(Tenant $tenant): array
    {
        return [
            'id' => $tenant->id,
            'tenantId' => $tenant->id,
            'domain' => $tenant->domain,
            'isPrimary' => true,
            'status' => 'active',
            'verifiedAt' => null,
            'createdAt' => $tenant->created_at?->toISOString(),
            'updatedAt' => $tenant->updated_at?->toISOString(),
        ];
    }
}
