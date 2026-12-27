<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Services\CompanyAccessService;
use App\Modules\CentralModule\v1\Platform\Services\CompanyService;
use App\Modules\CentralModule\v1\Platform\Services\PlatformUserService;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function __construct(
        private PlatformUserService $service,
        private CompanyService $companies,
        private CompanyAccessService $access,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $organization = $this->organization($request);
        $userId = $request->user()?->getKey() ? (string) $request->user()->getKey() : '';

        $companies = $this->access->companiesForUser($organization, $userId)
            ->sortBy('name')
            ->map(fn (PlatformCompany $company) => $this->service->companyPayload($company))
            ->values()
            ->all();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Companies fetched successfully',
            'data' => $companies,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $organization = $this->organization($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('central.platform_companies', 'code')
                    ->where(fn ($query) => $query->where('company_id', $organization->id)),
            ],
            'currency' => ['nullable', 'string', 'size:3'],
            'isActive' => ['nullable', 'boolean'],
        ]);

        $company = $this->companies->create($organization, $data);

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Company created successfully',
            'data' => $this->service->companyPayload($company),
        ], 201);
    }

    private function organization(Request $request): Company
    {
        $context = TenantContext::fromRequest($request);
        $organization = Company::query()->find($context->tenantId);

        if (! $organization) {
            abort(404, 'Company not found.');
        }

        return $organization;
    }
}
