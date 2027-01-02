<?php

namespace App\Modules\CentralModule\v1\Company\Controllers\Api;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Company\Facades\CompanyFacade;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function index(Request $request): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);

        if ($context->tenantId === '') {
            return new SuccessResource([], 'Companies fetched successfully', 200);
        }

        $companies = CompanyFacade::getAllByTenantId($context->tenantId)
            ->sortBy('name')
            ->map(fn ($company) => CompanyFacade::companyPayload($company))
            ->values()
            ->all();

        return new SuccessResource($companies, 'Companies fetched successfully', 200);
    }

    public function store(Request $request): JsonResponse|SuccessResource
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
                    ->where(fn ($query) => $query->where('tenant_id', $tenant->tenant_id ?: $tenant->id)),
            ],
            'domain' => ['sometimes', 'nullable', 'string', 'max:253'],
            'subdomain' => ['sometimes', 'nullable', 'string', 'max:63', 'regex:/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/'],
            'currency' => ['nullable', 'string', 'size:3'],
            'isActive' => ['nullable', 'boolean'],
            'fiscalYear' => ['sometimes', 'nullable', 'integer', 'min:2000', 'max:2100'],
            'fiscalYearName' => ['sometimes', 'nullable', 'string', 'max:50'],
            'startDate' => ['sometimes', 'nullable', 'date'],
            'endDate' => ['sometimes', 'nullable', 'date'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
        ]);

        $company = CompanyFacade::create($tenant, $data, $actingUser);

        return new SuccessResource(CompanyFacade::companyPayload($company), 'Company created successfully', 201);
    }

    public function update(Request $request, string $company): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);
        $companyModel = $this->findCompany($context->tenantId, $tenant, $company);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['sometimes', 'required', 'string', 'max:20'],
            'currency' => ['sometimes', 'required', 'string', 'size:3'],
            'isActive' => ['sometimes', 'boolean'],
            'domain' => ['sometimes', 'nullable', 'string', 'max:253'],
            'subdomain' => ['sometimes', 'nullable', 'string', 'max:63', 'regex:/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
        ]);

        $updated = CompanyFacade::update($companyModel, $data, $tenant);

        return new SuccessResource(CompanyFacade::companyPayload($updated), 'Company updated successfully', 200);
    }

    public function startDatabase(Request $request, string $company): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);
        $companyModel = $this->findCompany($context->tenantId, $tenant, $company);

        if (! $tenant) {
            abort(404, 'Company not found.');
        }

        $data = $request->validate([
            'databaseName' => ['sometimes', 'nullable', 'string', 'max:63', 'regex:/^[a-z0-9][a-z0-9_]*$/'],
            'fiscalYear' => ['sometimes', 'nullable', 'integer', 'min:2000', 'max:2100'],
            'fiscalYearName' => ['sometimes', 'nullable', 'string', 'max:50'],
            'startDate' => ['sometimes', 'nullable', 'date'],
            'endDate' => ['sometimes', 'nullable', 'date'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
            'createFiscalYear' => ['sometimes', 'boolean'],
        ]);

        $updated = CompanyFacade::startDatabase($tenant, $companyModel, $data, $request->user());

        return new SuccessResource(CompanyFacade::companyPayload($updated), 'Company database started successfully', 200);
    }

    public function updateDatabase(Request $request, string $company): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);
        $companyModel = $this->findCompany($context->tenantId, $tenant, $company);

        $data = $request->validate([
            'databaseName' => ['sometimes', 'nullable', 'string', 'max:63', 'regex:/^[a-z0-9][a-z0-9_]*$/'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
        ]);

        $updated = CompanyFacade::updateDatabase($companyModel, $data);

        return new SuccessResource(CompanyFacade::companyPayload($updated), 'Company database updated successfully', 200);
    }

    public function removeDatabase(Request $request, string $company): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);
        $companyModel = $this->findCompany($context->tenantId, $tenant, $company);

        $updated = CompanyFacade::removeDatabase($companyModel);

        return new SuccessResource(CompanyFacade::companyPayload($updated), 'Company database removed successfully', 200);
    }

    public function destroy(Request $request, string $company): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);
        $companyModel = $this->findCompany($context->tenantId, $tenant, $company);

        CompanyFacade::deleteCompany($companyModel);

        return new SuccessResource(null, 'Company and database deleted successfully', 200);
    }

    public function storeFiscalYear(Request $request, string $company): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);
        $companyModel = $this->findCompany($context->tenantId, $tenant, $company);

        if (! $tenant) {
            abort(404, 'Company not found.');
        }

        $data = $request->validate([
            'name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'year' => ['sometimes', 'nullable', 'integer', 'min:2000', 'max:2100'],
            'start_date' => ['sometimes', 'nullable', 'date'],
            'end_date' => ['sometimes', 'nullable', 'date'],
            'status' => ['sometimes', 'in:open,closed'],
            'isActive' => ['sometimes', 'boolean'],
        ]);

        $fiscalYear = CompanyFacade::createFiscalYear($tenant, $companyModel, $data);

        return new SuccessResource($fiscalYear, 'Fiscal year created successfully', 201);
    }

    public function restore(Request $request, string $company): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);
        $companyModel = $this->findCompany($context->tenantId, $tenant, $company, true);

        if ($companyModel->trashed()) {
            $companyModel->restore();
        }

        return new SuccessResource(CompanyFacade::companyPayload($companyModel->fresh()), 'Company restored successfully', 200);
    }

    private function findCompany(string $tenantId, mixed $tenant, string $companyId, bool $withTrashed = false): mixed
    {
        return CompanyFacade::findForTenant($tenantId, $companyId, $withTrashed);
    }

    private function tenant(Request $request): mixed
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);

        if (! $tenant) {
            $user = $request->user();
            if ($user && ! empty($user->domain)) {
                $tenant = CompanyFacade::findOrCreateTenantForUser($user);
            }
        }

        if (! $tenant) {
            abort(422, 'Set the tenant domain before creating a company.');
        }

        return $tenant;
    }
}
