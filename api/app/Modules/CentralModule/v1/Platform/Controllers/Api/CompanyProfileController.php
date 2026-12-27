<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use App\Modules\CentralModule\v1\Platform\Services\DomainService;
use App\Modules\CentralModule\v1\Platform\Services\PlatformUserService;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CompanyProfileController extends Controller
{
    public function __construct(
        private PlatformUserService $service,
        private DomainService $domains,
    ) {}

    public function show(Request $request): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        $organization = Company::query()->find($context->tenantId);

        if (! $organization) {
            abort(404, 'Company not found.');
        }

        $organization->loadMissing(['domains', 'companies']);

        $primary = $organization->domains->firstWhere('is_primary', true)
            ?? $organization->domains->first();

        $payload = $this->service->companySummary($organization);
        $payload['domain'] = $primary?->domain;
        $payload['domainUrl'] = $primary ? $this->domainUrl($primary->domain) : null;
        $payload['domains'] = $organization->domains
            ->map(fn (TenantDomain $domain) => $this->domains->toArray($domain))
            ->values()
            ->all();
        $payload['companies'] = $organization->companies
            ->map(fn ($company) => $this->service->companyPayload($company))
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
