<?php

namespace App\Http\Middleware;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = null;
        $company = null;

        // Resolve by the full host. A company-level domain maps to the company
        // and the company database. A tenant-level domain maps to the tenant.
        $host = strtolower($request->getHost());
        $candidates = array_values(array_unique(array_filter([
            $host,
            $this->withoutLocalDomain($host),
        ])));

        if ($candidates !== []) {
            // Company-level domain (companies.domain).
            $company = Company::query()
                ->whereIn('domain', $candidates)
                ->where('status', 'active')
                ->first();

            if ($company) {
                $tenant = $this->rootCompanyFor($company);
            }

            // Tenant-level domain (tenants.domain).
            if (! $tenant) {
                $tenantRow = Tenant::query()->whereIn('domain', $candidates)->first();

                if ($tenantRow) {
                    $rootCompany = Company::query()
                        ->where('subdomain', $tenantRow->domain)
                        ->where('status', 'active')
                        ->first();

                    if (! $rootCompany) {
                        $rootCompany = Company::query()
                            ->where('tenant_id', $tenantRow->id)
                            ->where('status', 'active')
                            ->first();
                    }

                    if (! $rootCompany) {
                        $rootCompany = Company::query()
                            ->where('owner_email', $tenantRow->email)
                            ->where('status', 'active')
                            ->first();
                    }

                    $tenant = $rootCompany ?: $tenantRow;
                }
            }
        }

        // Resolve the company from the browser host sent by the frontend.
        if (! $tenant) {
            $domainHeader = strtolower(trim((string) $request->header('X-Tenant-Domain', '')));
            $headerCandidates = array_values(array_unique(array_filter([
                $domainHeader,
                $this->withoutLocalDomain($domainHeader),
            ])));

            if ($headerCandidates !== []) {
                $company = Company::query()
                    ->whereIn('domain', $headerCandidates)
                    ->where('status', 'active')
                    ->first();

                if ($company) {
                    $tenant = $this->rootCompanyFor($company);
                }
            }
        }

        // Try to resolve from subdomain (e.g., acme.yourdomain.com)
        if (! $tenant) {
            $parts = explode('.', $host);

            if (count($parts) > 2) {
                $subdomain = $parts[0];
                $matched = Company::where('subdomain', $subdomain)->where('status', 'active')->first()
                    ?: Company::where('slug', $subdomain)->where('status', 'active')->first();

                if ($matched) {
                    $company = $matched;
                    $tenant = $this->rootCompanyFor($matched);
                }
            }
        }

        // Try to resolve from authenticated user's JWT claims
        if (! $tenant && $user = Auth::user()) {
            $tenant = $user->tenant;
        }

        // Try to resolve from subdomain header (X-Tenant-Slug)
        if (! $tenant && $slug = $request->header('X-Tenant-Slug')) {
            $slug = strtolower(trim((string) $slug));
            $matched = Company::query()
                ->where('status', 'active')
                ->where(function ($query) use ($slug) {
                    $query->where('slug', $slug)
                        ->orWhere('subdomain', $slug)
                        ->orWhere('domain', $slug);
                })
                ->first();

            if ($matched) {
                $company = $matched;
                $tenant = $this->rootCompanyFor($matched);
            } else {
                $tenant = Company::where('slug', $slug)->where('status', 'active')->first();
            }
        }

        // Try to resolve from the X-Tenant-Id header (legacy alias of the tenant company id)
        if (! $tenant && $orgId = $request->header('X-Tenant-Id')) {
            $tenant = Company::where('id', $orgId)->where('status', 'active')->first();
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

    /**
     * Local development hosts use the .localhost suffix. Remove it so a
     * company subdomain such as freight.blueharbor.demo.localhost resolves
     * through the stored freight.blueharbor.demo domain.
     */
    private function rootCompanyFor(Company $company): Company
    {
        if ($company->tenant_id) {
            $root = Company::query()->find($company->tenant_id);

            if ($root) {
                return $root;
            }

            $root = Company::query()
                ->where('tenant_id', $company->tenant_id)
                ->orderBy('created_at')
                ->first();

            if ($root) {
                return $root;
            }
        }

        return $company;
    }

    private function withoutLocalDomain(string $host): string
    {
        return (string) preg_replace('/\.localhost$/i', '', strtolower($host));
    }
}
