<?php

namespace App\Http\Middleware;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Services\TenantDatabaseManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveContext
{
    public function __construct(private TenantDatabaseManager $tenants) {}

    /**
     * Build the trusted tenant/company context from the authenticated user.
     * company_id and fiscal_year_id from the client are validated against the tenant.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $tenant = $request->attributes->get('tenant');

        if (! ($tenant instanceof Company)) {
            $tenant = $user->tenantId ? Company::find($user->tenantId) : null;
        }

        if (! $tenant && ! empty($user->domain)) {
            $tenant = Company::query()
                ->where('tenant_id', $user->getKey())
                ->orderBy('created_at')
                ->first();
        }

        if (! $tenant && ! empty($user->email)) {
            $tenant = Company::query()
                ->whereNull('tenant_id')
                ->where('owner_email', $user->email)
                ->first();
        }

        if (! $tenant) {
            abort(403, 'Tenant not found.');
        }

        $fiscalYearId = $request->header('X-Fiscal-Year-Id');
        $domainCompany = $request->attributes->get('tenant_company');

        // Bind the request to the company selected by the subdomain.
        if ($domainCompany) {
            $request->headers->set('X-Company-Id', (string) $domainCompany->id);
        } else {
            $request->headers->remove('X-Company-Id');
        }

        try {
            $context = $this->tenants->configure($tenant, $request, $fiscalYearId);
            $request->attributes->set('tenant', $tenant);
            $request->attributes->set('tenant_context', $context);

            return $next($request);
        } finally {
            $this->tenants->reset();
        }
    }
}
