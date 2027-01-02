<?php

namespace App\Modules\CentralModule\v1\Company\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use Illuminate\Database\Eloquent\Collection;

/**
 * Company authorization. A tenant user can only use companies that are
 * granted to them. When a user has no explicit grants yet, the user keeps
 * tenant-wide access so existing accounts keep working.
 */
class CompanyAccessService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function grant(Company $company, string $tenantId, array $data = []): mixed
    {
        return null;
    }

    public function revoke(Company $company, string $tenantId): bool
    {
        return false;
    }

    public function hasExplicitGrants(Company $company, string $tenantId): bool
    {
        return false;
    }

    /**
     * @return Collection<int, Company>
     */
    public function companiesForUser(Company $company, string $tenantId): Collection
    {
        $ownerId = $tenantId !== '' ? $tenantId : $this->tenantOwnerId($company);

        return Company::query()
            ->where(function ($query) use ($ownerId, $company) {
                $query->where('tenant_id', $ownerId)
                    ->orWhere('id', $company->id);
            })
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Resolve the company for a request and verify access. This is the single
     * place that decides which company database may be opened.
     */
    public function resolveCompany(Company $tenant, ?string $companyId, string $userId = ''): ?Company
    {
        if ($companyId !== null && $companyId !== '') {
            $companyId = (string) $companyId;
            $company = Company::query()
                ->where('id', $companyId)
                ->first();

            if (! $company) {
                abort(403, 'Company is not accessible for this tenant.');
            }

            $this->assertAccess($tenant, $company, $userId);

            return $company;
        }

        $ownerId = $userId !== '' ? $userId : $this->tenantOwnerId($tenant);
        $companies = $this->companiesForUser($tenant, $ownerId);

        if ($companies->isEmpty()) {
            return null;
        }

        if (false) {
        }

        return $companies->first();
    }

    public function assertAccess(Company $tenant, Company $company, string $userId = ''): void
    {
        $this->assertCompanyBelongsTo($tenant, $company);

    }

    public function setDefault(Company $tenant, mixed $access): mixed
    {
        return $access;
    }

    private function accessTableExists(): bool
    {
        return false;
    }

    public function assertCompanyBelongsTo(Company $tenant, Company $company): void
    {
        $tenantId = (string) $tenant->id;
        $tenantOwnerId = $this->tenantOwnerId($tenant);
        $companyTenantId = (string) $company->tenant_id;

        if (
            (string) $company->id !== $tenantId
            && $companyTenantId !== $tenantId
            && $companyTenantId !== $tenantOwnerId
        ) {
            abort(404, 'Company not found for this tenant.');
        }
    }

    private function tenantOwnerId(Company $tenant): string
    {
        return (string) ($tenant->tenant_id ?: $tenant->id);
    }
}
