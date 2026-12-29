<?php

namespace App\Modules\CentralModule\v1\Company\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Facades\CompanyFacade;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Platform\Facades\PlatformUserFacade;
use App\Modules\CentralModule\v1\Tenant\Facades\TenantDomainFacade;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CompanyProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $tenant = Company::query()->find($context->tenantId);

        if (! $tenant) {
            abort(404, 'Company not found.');
        }

        $tenant->loadMissing(['companies']);

        $primaryDomain = $tenant->subdomain;
        $baseDomain = (string) config('platform.domain', 'localhost');
        $domain = $primaryDomain ? $primaryDomain.'.'.$baseDomain : null;

        $payload = PlatformUserFacade::companySummary($tenant);
        $payload['domain'] = $domain;
        $payload['domainUrl'] = $domain ? $this->domainUrl($domain) : null;
        if ($domain !== null) {
            TenantDomainFacade::ensurePrimary($tenant->id, $domain);
        }

        $payload['domains'] = TenantDomainFacade::listForTenant($tenant->id)
            ->map(fn ($item) => [
                'id' => $item->id,
                'tenantId' => $item->tenant_id,
                'domain' => $item->domain,
                'isPrimary' => (bool) $item->is_primary,
                'status' => $item->status,
                'verifiedAt' => $item->verified_at?->toISOString(),
                'createdAt' => $item->created_at?->toISOString(),
                'updatedAt' => $item->updated_at?->toISOString(),
            ])
            ->values()
            ->all();
        $payload['companies'] = $tenant->companies
            ->map(fn (Company $company) => CompanyFacade::companyPayload($company))
            ->values()
            ->all();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company fetched successfully',
            'data' => $payload,
        ]);
    }

    private function domainUrl(string $domain): string
    {
        $scheme = (string) config('platform.scheme', 'http');

        return rtrim($scheme, '://').'://'.$domain;
    }
}
