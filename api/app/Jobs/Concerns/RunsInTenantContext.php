<?php

namespace App\Jobs\Concerns;

use App\Jobs\Middleware\ResolveTenantJobContext;

/**
 * Add to queued jobs that touch tenant company databases. The job stores the
 * tenant/company/fiscal-year identity and re-selects the database and
 * schema before handle() runs, then restores the connection afterwards.
 */
trait RunsInTenantContext
{
    public ?string $tenantId = null;

    public ?string $companyId = null;

    public ?string $fiscalYearId = null;

    public string $userId = '';

    public string $role = 'admin';

    public function forTenant(
        string $tenantId,
        ?string $companyId = null,
        ?string $fiscalYearId = null,
        string $userId = '',
        string $role = 'admin',
    ): static {
        $this->tenantId = $tenantId;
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
