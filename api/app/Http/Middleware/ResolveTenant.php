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
        $tenant = $domain ? $this->tenantForDomain($domain) : null;
        $company = $domain?->company_id ? PlatformCompany::query()->find($domain->company_id) : null;

        // Try to resolve from subdomain (e.g., acme.yourdomain.com)
        if (! $tenant) {
            $parts = explode('.', strtolower($request->getHost()));

            if (count($parts) > 2) {
                $subdomain = $parts[0];
                $tenant = Company::where('subdomain', $subdomain)->where('status', 'active')->first()
                    ?: Company::where('slug', $subdomain)->where('status', 'active')->first();
            }
        }

        // Try to resolve from authenticated user's JWT claims
        if (! $tenant && $user = auth()->user()) {
            $tenant = $user->tenant;
        }

        // Try to resolve from subdomain header (X-Tenant-Slug)
        if (! $tenant && $slug = $request->header('X-Tenant-Slug')) {
            $tenant = Company::where('slug', $slug)->where('status', 'active')->first();
        }

        // Try to resolve from the X-Tenant-Id header (legacy alias of the tenant company id)
        if (! $tenant && $orgId = $request->header('X-Tenant-Id')) {
            $tenant = Company::where('id', $orgId)->where('status', 'active')->first();
        }

        // Try to resolve from the X-Tenant-Id header (alias of the tenant company id)
        if (! $tenant && $tenantId = $request->header('X-Tenant-Id')) {
            $tenant = Company::where('id', $tenantId)->where('status', 'active')->first();
        }

        if ($tenant) {
            $request->attributes->set('tenant', $tenant);
            $request->attributes->set('tenant_schema', $tenant->schema_name ?: 'public');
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

    private function tenantForDomain(TenantDomain $domain): ?Company
    {
        return Company::query()
            ->where('id', $domain->tenant_id)
            ->where('status', 'active')
            ->first();
    }
}
