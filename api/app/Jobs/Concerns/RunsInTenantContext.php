<?php

namespace App\Jobs\Concerns;

use App\Jobs\Middleware\ResolveTenantJobContext;

/**
 * Add to queued jobs that touch tenant company databases. The job stores the
 * organization/company/fiscal-year identity and re-selects the database and
 * schema before handle() runs, then restores the connection afterwards.
 */
trait RunsInTenantContext
{
    public ?string $organizationId = null;

    public ?string $companyId = null;

    public ?string $fiscalYearId = null;

    public string $userId = '';

    public string $role = 'admin';

    public function forTenant(
        string $organizationId,
        ?string $companyId = null,
        ?string $fiscalYearId = null,
        string $userId = '',
        string $role = 'admin',
    ): static {
        $this->organizationId = $organizationId;
        $this->companyId = $companyId;
        $this->fiscalYearId = $fiscalYearId;
        $this->userId = $userId;
        $this->role = $role;

        return $this;
    }

    /**
     * @return array<int, object>
     */
    public function middleware(): array
    {
        return [new ResolveTenantJobContext];
    }
}
