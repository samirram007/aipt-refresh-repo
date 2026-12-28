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
            $tenant = Company::query()->find($context->tenantId);
            $company = PlatformCompany::query()
                ->where('company_id', $context->tenantId)
                ->where('id', $context->companyId)
                ->first();

            if ($tenant && $company) {
                app(CompanyApplicationService::class)->assertEnabled($tenant, $company, $module);
            }

            return $next($request);
        }

        $activation = CompanyModule::whereHas('company', fn ($q) => $q->where('company_id', $context->tenantId))
            ->where('module', $module)
            ->first();

        // Modules are enabled per company; a tenant keeps access if any company enables it.
        if ($activation && ! $activation->is_enabled) {
            abort(403, "Module '{$module}' is not enabled for this tenant.");
        }

        return $next($request);
    }
}
