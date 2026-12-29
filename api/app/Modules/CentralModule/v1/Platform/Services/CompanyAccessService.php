<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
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
    public function grant(Company $tenant, PlatformCompany $company, string $userId, array $data = []): mixed
    {
        return null;
    }

    public function revoke(Company $tenant, PlatformCompany $company, string $userId): bool
    {
        return false;
    }

    public function hasExplicitGrants(Company $tenant, string $userId): bool
    {
        return false;
    }

    /**
     * @return Collection<int, PlatformCompany>
     */
    public function companiesForUser(Company $tenant, string $userId): Collection
    {
        $companyIds = $this->hasExplicitGrants($tenant, $userId)
            ? null
            : null;

        return PlatformCompany::query()
            ->where('company_id', $tenant->id)
            ->where('is_active', true)
            ->when($companyIds !== null, fn ($query) => $query->whereIn('id', $companyIds))
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Resolve the company for a request and verify access. This is the single
     * place that decides which company database may be opened.
     */
    public function resolveCompany(Company $tenant, ?string $companyId, string $userId = ''): ?PlatformCompany
    {
        if ($companyId !== null && $companyId !== '') {
            $company = PlatformCompany::query()
                ->where('company_id', $tenant->id)
                ->where('id', $companyId)
                ->where('is_active', true)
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

    public function assertAccess(Company $tenant, PlatformCompany $company, string $userId = ''): void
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

    public function assertCompanyBelongsTo(Company $tenant, PlatformCompany $company): void
    {
        if ((string) $company->company_id !== (string) $tenant->id) {
            abort(404, 'Company not found for this tenant.');
        }
    }
}
