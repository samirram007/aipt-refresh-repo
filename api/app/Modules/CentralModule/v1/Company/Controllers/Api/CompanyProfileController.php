<?php

namespace App\Modules\CentralModule\v1\Company\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Facades\CompanyFacade;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Services\CompanyDomainService;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CompanyProfileController extends Controller
{
    public function __construct(private CompanyDomainService $domains) {}

    public function show(Request $request): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $tenant = Company::query()->find($context->tenantId);

        if (! $tenant) {
            abort(404, 'Company not found.');
        }

        $tenant->loadMissing(['companies']);

        $domain = $this->domains->tenantDomainFor($tenant) ?? $tenant->subdomain;
        if ($domain && ! Tenant::query()->where('domain', $domain)->exists()) {
            $domain = null;
        }

        $domains = $domain ? [[
            'id' => $tenant->id,
            'tenantId' => $tenant->id,
            'domain' => $domain,
            'isPrimary' => true,
            'status' => 'active',
            'verifiedAt' => null,
            'createdAt' => $tenant->created_at?->toISOString(),
            'updatedAt' => $tenant->updated_at?->toISOString(),
        ]] : [];

        $payload = $this->tenantPayload($tenant, $domain, $domains);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company fetched successfully',
            'data' => $payload,
        ]);
    }

    /**
     * Build the tenant profile from the Company module data. This controller
     * does not depend on the platform admin services.
     *
     * @param  array<int, array<string, mixed>>  $domains
     * @return array<string, mixed>
     */
    private function tenantPayload(Company $tenant, ?string $domain, array $domains): array
    {
        $companyIds = collect([$tenant->id])
            ->merge($tenant->companies->pluck('id'))
            ->unique()
            ->values()
            ->all();

        $enabledModulesCount = CompanyModule::query()
            ->whereIn('company_id', $companyIds)
            ->where('is_enabled', true)
            ->distinct('module')
            ->count('module');

        return [
            'id' => $tenant->id,
            'name' => $tenant->name,
            'slug' => $tenant->slug,
            'subdomain' => $tenant->subdomain,
            'tenantDatabase' => $tenant->tenant_database,
            'schemaName' => $tenant->schema_name,
            'plan' => $tenant->plan,
            'status' => $tenant->status,
            'fiscalYear' => $tenant->fiscal_year,
            'settings' => (array) ($tenant->settings ?? []),
            'ownerName' => $tenant->owner_name,
            'ownerEmail' => $tenant->owner_email,
            'primaryDomain' => $domain ?? $tenant->subdomain,
            'domainsCount' => count($domains),
            'companiesCount' => $tenant->companies->count(),
            'enabledModulesCount' => $enabledModulesCount,
            'createdAt' => $tenant->created_at?->toISOString(),
            'updatedAt' => $tenant->updated_at?->toISOString(),
            'domain' => $domain,
            'domainUrl' => $domain ? $this->domainUrl($domain) : null,
            'domains' => $domains,
            'companies' => $tenant->companies
                ->map(fn (Company $company) => CompanyFacade::companyPayload($company))
                ->values()
                ->all(),
        ];
    }

    private function domainUrl(string $domain): string
    {
        $scheme = (string) config('platform.scheme', 'http');

        return rtrim($scheme, '://').'://'.$domain;
    }
}
