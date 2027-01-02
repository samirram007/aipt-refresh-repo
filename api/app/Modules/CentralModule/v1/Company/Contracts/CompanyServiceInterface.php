<?php

namespace App\Modules\CentralModule\v1\Company\Contracts;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use Illuminate\Database\Eloquent\Collection;

/**
 * Company lifecycle and access capabilities for a tenant.
 */
interface CompanyServiceInterface
{
    public function getAllByTenantId(string $tenantId): Collection;

    /**
     * Resolve the tenant company for a tenant ID. The tenant ID may be the
     * tenant user ID or the tenant company ID.
     */
    public function resolveTenant(string $tenantId): ?Company;

    /**
     * Assert that a company belongs to a tenant and is active.
     */
    public function findForTenant(string $tenantId, string $companyId, bool $withTrashed = false): Company;

    public function findById(string $companyId, bool $withTrashed = false): ?Company;

    public function currentDatabaseCompany(string $tenantId): Company;

    public function findOrCreateTenantForUser(object $user): ?Company;

    public function tenantDomainExists(string $domain): bool;

    public function enabledModulesCount(array $companyIds): int;

    public function companyModuleOverrides(string $companyId);

    public function assertAccessible(string $tenantId, ?string $companyId): Company;

    /**
     * Create a company under a tenant and provision its database, schemas and
     * opening fiscal year.
     *
     * @param  array{
     *     name: string,
     *     code: string,
     *     subdomain?: string,
     *     currency?: string,
     *     isActive?: bool,
     *     fiscalYear?: int,
     *     startDate?: string,
     *     endDate?: string,
     *     timezone?: string,
     * }  $data
     */
    public function create(Company $tenant, array $data, ?User $actingUser = null): Company;

    /**
     * Provision and start the database for an existing company.
     *
     * @param  array<string, mixed>  $data
     */
    public function startDatabase(Company $tenant, Company $company, array $data, ?User $actingUser = null): Company;

    /**
     * Remove the provisioned database for a company.
     */
    public function removeDatabase(Company $company): Company;

    /**
     * Update configuration options of an existing company database.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateDatabase(Company $company, array $data): Company;

    /**
     * Create a fiscal year for a company that already has a database.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function createFiscalYear(Company $tenant, Company $company, array $data): array;

    /**
     * Remove the company database and soft-delete the company.
     */
    public function deleteCompany(Company $company): void;

    /**
     * Update a company's editable fields.
     */
    public function update(Company $company, array $data, ?Company $tenant = null): Company;

    /**
     * Normalize a company code for storage and lookup.
     */
    public function normalizeCode(string $code): string;
}
