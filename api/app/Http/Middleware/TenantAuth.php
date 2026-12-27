<?php

namespace App\Http\Middleware;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Services\TenantDatabaseManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authenticates the request (Bearer token or cookie) and activates the tenant
 * company database + fiscal-year schema. Used by the ported ERP modules.
 */
class TenantAuth
{
    public function __construct(private TenantDatabaseManager $tenants) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken() ?? $request->cookie('token');

        if ($token) {
            try {
                JWTAuth::setToken($token);
                $user = JWTAuth::authenticate();
                if ($user) {
                    Auth::guard('jwt')->setUser($user);
                }
            } catch (\Throwable) {
                abort(401, 'Invalid or expired token.');
            }
        }

        $user = Auth::guard('jwt')->user() ?? $request->user();

        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        $organization = Company::find($user->company_id);

        if (! $organization) {
            abort(403, 'Tenant not found.');
        }

        $fiscalYearId = $request->header('X-Fiscal-Year-Id')
            ?: $request->attributes->get('fiscal_year_id');

        $domainCompany = $request->attributes->get('tenant_company');

        if ($domainCompany && ! $request->header('X-Company-Id')) {
            $request->headers->set('X-Company-Id', (string) $domainCompany->id);
        }

        try {
            $this->tenants->configure($organization, $request, $fiscalYearId);

            return $next($request);
        } finally {
            $this->tenants->reset();
        }
    }
}
