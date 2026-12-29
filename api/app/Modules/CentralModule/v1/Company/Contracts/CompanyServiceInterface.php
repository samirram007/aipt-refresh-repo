<?php

namespace App\Modules\CentralModule\v1\Company\Contracts;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;

/**
 * Company lifecycle and access capabilities for a tenant.
 */
interface CompanyServiceInterface
{
    /**
     * Assert that a company belongs to a tenant and is active.
     */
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
     * Update a company's editable fields.
     */
    public function update(Company $company, array $data): Company;

    /**
     * Normalize a company code for storage and lookup.
     */
    public function normalizeCode(string $code): string;
}
