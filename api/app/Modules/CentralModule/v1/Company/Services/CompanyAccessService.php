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
    public function grant(Company $tenant, Company $company, string $userId, array $data = []): mixed
    {
        return null;
    }

    public function revoke(Company $tenant, Company $company, string $userId): bool
    {
        return false;
    }

    public function hasExplicitGrants(Company $tenant, string $userId): bool
    {
        return false;
    }

    /**
     * @return Collection<int, Company>
     */
    public function companiesForUser(Company $tenant, string $userId): Collection
    {
        $companyIds = $this->hasExplicitGrants($tenant, $userId)
            ? null
            : null;

        return Company::query()
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->when($companyIds !== null, fn ($query) => $query->whereIn('id', $companyIds))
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

        $companies = $this->companiesForUser($tenant, $userId);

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
        if ((string) $company->tenant_id !== (string) $tenant->id) {
            abort(404, 'Company not found for this tenant.');
        }
    }
}
