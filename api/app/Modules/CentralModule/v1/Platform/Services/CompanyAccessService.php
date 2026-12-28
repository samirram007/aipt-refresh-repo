<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyUser;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
    public function grant(Company $tenant, PlatformCompany $company, string $userId, array $data = []): ?CompanyUser
    {
        if (! $this->accessTableExists()) {
            return null;
        }

        $this->assertCompanyBelongsTo($tenant, $company);

        return DB::connection('central')->transaction(function () use ($tenant, $company, $userId, $data) {
            $isDefault = (bool) ($data['is_default'] ?? false);

            if ($isDefault) {
                CompanyUser::query()
                    ->where('tenant_id', $tenant->id)
                    ->where('user_id', $userId)
                    ->update(['is_default' => false]);
            }

            return CompanyUser::query()->updateOrCreate(
                ['company_id' => $company->id, 'user_id' => $userId],
                [
                    'tenant_id' => $tenant->id,
                    'role' => $data['role'] ?? 'member',
                    'is_default' => $isDefault,
                    'status' => $data['status'] ?? 'active',
                ],
            );
        });
    }

    public function revoke(Company $tenant, PlatformCompany $company, string $userId): bool
    {
        return (bool) CompanyUser::query()
            ->where('tenant_id', $tenant->id)
            ->where('company_id', $company->id)
            ->where('user_id', $userId)
            ->delete();
    }

    public function hasExplicitGrants(Company $tenant, string $userId): bool
    {
        if ($userId === '' || ! $this->accessTableExists()) {
            return false;
        }

        return CompanyUser::query()
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->exists();
    }

    /**
     * @return Collection<int, PlatformCompany>
     */
    public function companiesForUser(Company $tenant, string $userId): Collection
    {
        $companyIds = $this->hasExplicitGrants($tenant, $userId)
            ? CompanyUser::query()
                ->where('tenant_id', $tenant->id)
                ->where('user_id', $userId)
                ->where('status', 'active')
                ->pluck('company_id')
                ->all()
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

        if ($userId !== '' && $this->hasExplicitGrants($tenant, $userId)) {
            $defaultCompanyId = CompanyUser::query()
                ->where('tenant_id', $tenant->id)
                ->where('user_id', $userId)
                ->where('status', 'active')
                ->where('is_default', true)
                ->value('company_id');

            if ($defaultCompanyId) {
                $default = $companies->firstWhere('id', $defaultCompanyId);

                if ($default) {
                    return $default;
                }
            }
        }

        return $companies->first();
    }

    public function assertAccess(Company $tenant, PlatformCompany $company, string $userId = ''): void
    {
        $this->assertCompanyBelongsTo($tenant, $company);

        if ($userId === '' || ! $this->hasExplicitGrants($tenant, $userId)) {
            return;
        }

        $allowed = CompanyUser::query()
            ->where('tenant_id', $tenant->id)
            ->where('company_id', $company->id)
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->exists();

        if (! $allowed) {
            abort(403, 'You do not have access to this company.');
        }
    }

    public function setDefault(Company $tenant, CompanyUser $access): CompanyUser
    {
        CompanyUser::query()
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $access->user_id)
            ->update(['is_default' => false]);

        $access->update(['is_default' => true]);

        return $access->fresh();
    }

    private function accessTableExists(): bool
    {
        return Schema::connection('central')->hasTable('company_users');
    }

    public function assertCompanyBelongsTo(Company $tenant, PlatformCompany $company): void
    {
        if ((string) $company->company_id !== (string) $tenant->id) {
            abort(404, 'Company not found for this tenant.');
        }
    }
}
