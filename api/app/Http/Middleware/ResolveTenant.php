<?php

namespace App\Http\Middleware;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $domain = $this->findDomain($request->getHost())
            ?: $this->findDomain($this->withoutLocalDomain($request->getHost()));
        $organization = $domain ? $this->organizationForDomain($domain) : null;
        $company = $domain?->company_id ? PlatformCompany::query()->find($domain->company_id) : null;

        // Try to resolve from subdomain (e.g., acme.yourdomain.com)
        if (! $organization) {
            $parts = explode('.', strtolower($request->getHost()));

            if (count($parts) > 2) {
                $subdomain = $parts[0];
                $organization = Company::where('subdomain', $subdomain)->where('status', 'active')->first()
                    ?: Company::where('slug', $subdomain)->where('status', 'active')->first();
            }
        }

        // Try to resolve from authenticated user's JWT claims
        if (! $organization && $user = auth()->user()) {
            $organization = $user->organization;
        }

        // Try to resolve from subdomain header (X-Tenant-Slug)
        if (! $organization && $slug = $request->header('X-Tenant-Slug')) {
            $organization = Company::where('slug', $slug)->where('status', 'active')->first();
        }

        // Try to resolve from the X-Organization-Id header (legacy alias of the tenant company id)
        if (! $organization && $orgId = $request->header('X-Organization-Id')) {
            $organization = Company::where('id', $orgId)->where('status', 'active')->first();
        }

        // Try to resolve from the X-Tenant-Id header (alias of the tenant company id)
        if (! $organization && $tenantId = $request->header('X-Tenant-Id')) {
            $organization = Company::where('id', $tenantId)->where('status', 'active')->first();
        }

        if ($organization) {
            $request->attributes->set('tenant', $organization);
            $request->attributes->set('tenant_schema', $organization->schema_name ?: 'public');
        }

        if ($company) {
            $request->attributes->set('tenant_company', $company);
        }

        return $next($request);
    }

    private function findDomain(string $host): ?TenantDomain
    {
        try {
            return TenantDomain::query()
                ->where('domain', strtolower($host))
                ->where('status', 'active')
                ->first();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Local development hosts use the .localhost suffix. Remove it so a
     * company subdomain such as freight.blueharbor.demo.localhost resolves
     * through the stored freight.blueharbor.demo domain.
     */
    private function withoutLocalDomain(string $host): string
    {
        return (string) preg_replace('/\.localhost$/i', '', strtolower($host));
    }

    private function organizationForDomain(TenantDomain $domain): ?Company
    {
        return Company::query()
            ->where('id', $domain->tenant_id)
            ->where('status', 'active')
            ->first();
    }
}
