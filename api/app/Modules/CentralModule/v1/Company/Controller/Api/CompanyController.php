<?php

namespace App\Modules\CentralModule\v1\Company\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Company\Services\CompanyAccessService;
use App\Modules\CentralModule\v1\Company\Services\CompanyService;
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
        $tenant = $this->tenant($request);
        $userId = $request->user()?->getKey() ? (string) $request->user()->getKey() : '';

        $companies = $this->access->companiesForUser($tenant, $userId)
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
        $tenant = $this->tenant($request);
        $actingUser = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('central.platform_companies', 'code')
                    ->where(fn ($query) => $query->where('company_id', $tenant->id)),
            ],
            'subdomain' => ['sometimes', 'nullable', 'string', 'max:63', 'regex:/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/'],
            'currency' => ['nullable', 'string', 'size:3'],
            'isActive' => ['nullable', 'boolean'],
            'fiscalYear' => ['sometimes', 'nullable', 'integer', 'min:2000', 'max:2100'],
            'startDate' => ['sometimes', 'nullable', 'date'],
            'endDate' => ['sometimes', 'nullable', 'date'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64'],
        ]);

        $company = $this->companies->create($tenant, $data, $actingUser);

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Company created successfully',
            'data' => $this->service->companyPayload($company),
        ], 201);
    }

    private function tenant(Request $request): Company
    {
        $context = TenantContext::fromRequest($request);
        $tenant = Company::query()->find($context->tenantId);

        if (! $tenant) {
            abort(404, 'Company not found.');
        }

        return $tenant;
    }
}
