<?php

namespace App\Jobs\Middleware;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Services\TenantDatabaseManager;
use Closure;
use RuntimeException;

class ResolveTenantJobContext
{
    public function handle(object $job, Closure $next): mixed
    {
        if (empty($job->organizationId)) {
            return $next($job);
        }

        $organization = Company::query()->find($job->organizationId);

        if (! $organization) {
            throw new RuntimeException('Tenant organization not found for queued job.');
        }

        $manager = app(TenantDatabaseManager::class);

        try {
            $manager->configureFor(
                organization: $organization,
                companyId: $job->companyId ?? null,
                fiscalYearId: $job->fiscalYearId ?? null,
                userId: (string) ($job->userId ?? ''),
                role: (string) ($job->role ?? 'admin'),
            );

            return $next($job);
        } finally {
            $manager->reset();
        }
    }
}
