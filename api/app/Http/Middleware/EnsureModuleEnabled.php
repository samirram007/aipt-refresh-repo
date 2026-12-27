<?php

namespace App\Http\Middleware;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Services\CompanyApplicationService;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleEnabled
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $context = TenantContext::fromRequest($request);

        if ($context->companyId) {
            $organization = Company::query()->find($context->tenantId);
            $company = PlatformCompany::query()
                ->where('company_id', $context->tenantId)
                ->where('id', $context->companyId)
                ->first();

            if ($organization && $company) {
                app(CompanyApplicationService::class)->assertEnabled($organization, $company, $module);
            }

            return $next($request);
        }

        $activation = CompanyModule::where('tenant_id', $context->tenantId)
            ->where('module', $module)
            ->first();

        // Modules are enabled per company; a tenant keeps access if any company enables it.
        if ($activation && ! $activation->is_enabled) {
            abort(403, "Module '{$module}' is not enabled for this tenant.");
        }

        return $next($request);
    }
}
