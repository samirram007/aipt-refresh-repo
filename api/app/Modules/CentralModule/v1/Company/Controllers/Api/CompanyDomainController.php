<?php

namespace App\Modules\CentralModule\v1\Company\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Services\CompanyDomainService;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CompanyDomainController extends Controller
{
    public function __construct(private CompanyDomainService $domains) {}

    public function index(Request $request, string $company): JsonResponse
    {
        $tenantId = TenantContext::fromRequest($request)->tenantId;
        $this->assertCompanyBelongsToTenant($tenantId, $company);

        $companyModel = Company::query()->findOrFail($company);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company domains fetched successfully',
            'data' => $this->domains->companyDomainsPayload($companyModel),
        ]);
    }

    public function store(Request $request, string $company): JsonResponse
    {
        $tenantId = TenantContext::fromRequest($request)->tenantId;
        $this->assertCompanyBelongsToTenant($tenantId, $company);

        $data = $request->validate([
            'domain' => ['required', 'string', 'max:253'],
        ]);

        $companyModel = Company::query()->findOrFail($company);
        $tenant = Company::query()->findOrFail($tenantId);

        $domain = $this->domains->validateCompanyDomain($tenant, (string) $data['domain'], $company);

        $companyModel->forceFill(['domain' => $domain])->save();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company domain saved successfully',
            'data' => $this->domains->companyDomainsPayload($companyModel->fresh())[0] ?? null,
        ]);
    }

    public function destroy(Request $request, string $company, string $domain): JsonResponse
    {
        $tenantId = TenantContext::fromRequest($request)->tenantId;
        $this->assertCompanyBelongsToTenant($tenantId, $company);

        $companyModel = Company::query()->findOrFail($company);
        $companyModel->forceFill(['domain' => null])->save();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Domain deleted successfully',
        ]);
    }

    private function assertCompanyBelongsToTenant(string $tenantId, string $companyId): void
    {
        $exists = Company::query()
            ->where('id', $companyId)
            ->where(function ($builder) use ($tenantId) {
                $builder->where('id', $tenantId)->orWhere('tenant_id', $tenantId);
            })
            ->exists();

        if (! $exists) {
            abort(404, 'Company not found for this tenant.');
        }
    }
}
