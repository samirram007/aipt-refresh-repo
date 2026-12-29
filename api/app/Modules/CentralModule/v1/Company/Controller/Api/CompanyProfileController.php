<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Platform\Services\PlatformUserService;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CompanyProfileController extends Controller
{
    public function __construct(
        private PlatformUserService $service,
    ) {}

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

        $payload = $this->service->companySummary($tenant);
        $payload['domain'] = $domain;
        $payload['domainUrl'] = $domain ? $this->domainUrl($domain) : null;
        $payload['domains'] = [];
        $payload['companies'] = $tenant->companies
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
