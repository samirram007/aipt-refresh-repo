<?php

namespace App\Modules\CentralModule\v1\Company\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Facades\CompanyAccessFacade;
use App\Modules\CentralModule\v1\Company\Facades\CompanyFacade;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $context = TenantContext::fromRequest($request);
        dd($context);
        $tenant = $context->tenantId !== '' ? Company::query()->find($context->tenantId) : null;

        if (! $tenant) {
            return response()->json([
                'status' => true,
                'code' => 200,
                'message' => 'Companies fetched successfully',
                'data' => [],
            ]);
        }

        $userId = $request->user()?->getKey() ? (string) $request->user()->getKey() : '';

        $companies = CompanyAccessFacade::companiesForUser($tenant, $userId)
            ->sortBy('name')
            ->map(fn (Company $company) => CompanyFacade::companyPayload($company))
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
                Rule::unique('central.companies', 'code')
                    ->where(fn ($query) => $query->where('tenant_id', $tenant->id)),
            ],
            'domain' => ['sometimes', 'nullable', 'string', 'max:253'],
            'subdomain' => ['sometimes', 'nullable', 'string', 'max:63', 'regex:/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/'],
            'currency' => ['nullable', 'string', 'size:3'],
            'isActive' => ['nullable', 'boolean'],
            'fiscalYear' => ['sometimes', 'nullable', 'integer', 'min:2000', 'max:2100'],
            'startDate' => ['sometimes', 'nullable', 'date'],
            'endDate' => ['sometimes', 'nullable', 'date'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64'],
        ]);

        $company = CompanyFacade::create($tenant, $data, $actingUser);

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Company created successfully',
            'data' => CompanyFacade::companyPayload($company),
        ], 201);
    }

    private function tenant(Request $request): Company
    {
        $context = TenantContext::fromRequest($request);
        $tenant = $context->tenantId !== '' ? Company::query()->find($context->tenantId) : null;

        if (! $tenant) {
            $user = $request->user();
            if ($user && ! empty($user->domain)) {
                $tenant = Company::query()->firstOrCreate(
                    ['tenant_id' => $user->getKey()],
                    [
                        'name' => $user->name,
                        'code' => strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', (string) $user->name), 0, 6)) ?: 'TENANT',
                        'slug' => Str::slug($user->name) ?: 'tenant',
                        'subdomain' => Str::slug($user->name) ?: 'tenant',
                        'domain' => $user->domain,
                        'status' => 'active',
                    ],
                );
            }
        }

        if (! $tenant) {
            abort(422, 'Set the tenant domain before creating a company.');
        }

        return $tenant;
    }
}
