<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Company\Facades\CompanyApplicationFacade;
use App\Modules\CentralModule\v1\Company\Facades\CompanyFacade;
use App\Modules\CentralModule\v1\Platform\Facades\PlatformUserFacade;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

class PlatformCompanyController extends Controller
{
    public function index(Request $request): SuccessCollection
    {
        $filters = $request->only(['search', 'status', 'plan', 'sortBy', 'sortDir', 'perPage', 'page']);
        $result = PlatformUserFacade::listCompanies($filters);

        return (new SuccessCollection($result['data'], 'Companies fetched successfully', 200))
            ->additional(['meta' => $result['meta']]);
    }

    public function store(Request $request): JsonResponse|SuccessResource
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'plan' => ['sometimes', 'nullable', 'string', 'max:50'],
            'fiscalYear' => ['sometimes', 'nullable', 'integer', 'min:2000', 'max:2100'],
            'ownerName' => ['required', 'string', 'max:255'],
            'ownerEmail' => ['required', 'email', 'max:255'],
            'ownerPassword' => ['sometimes', 'nullable', 'string', 'min:8', 'max:100'],
            'domain' => ['sometimes', 'nullable', 'string', 'max:253'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
            'settings' => ['sometimes', 'array'],
            'settings.timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
        ]);

        return new SuccessResource(PlatformUserFacade::createTenant($data), 'Company created successfully', 201);
    }

    public function destroy(string $companyId): JsonResponse|SuccessResource
    {
        $company = $this->findRootCompany($companyId);

        PlatformUserFacade::deleteTenant($company);

        return new SuccessResource(null, 'Company deleted successfully', 200);
    }

    public function show(string $companyId): JsonResponse|SuccessResource
    {
        return new SuccessResource(PlatformUserFacade::companyDetail($this->findRootCompany($companyId)), 'Company fetched successfully', 200);
    }

    public function update(Request $request, string $companyId): JsonResponse|SuccessResource
    {
        $company = $this->findRootCompany($companyId);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'plan' => ['sometimes', 'required', 'string', 'max:50'],
            'status' => ['sometimes', 'required', 'string', 'max:50'],
            'fiscalYear' => ['sometimes', 'nullable', 'integer', 'min:2000', 'max:2100'],
            'ownerName' => ['sometimes', 'nullable', 'string', 'max:255'],
            'ownerEmail' => ['sometimes', 'nullable', 'email', 'max:255'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
            'settings' => ['sometimes', 'array'],
            'settings.timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
            'settings.invoiceFooter' => ['sometimes', 'nullable', 'string', 'max:255'],
            'settings.locale' => ['sometimes', 'nullable', 'string', 'max:16'],
            'settings.currency' => ['sometimes', 'nullable', 'string', 'max:8'],
        ]);

        if (array_key_exists('settings', $data)) {
            $data['settings'] = array_filter(
                $data['settings'],
                fn ($value, $key) => in_array($key, ['timezone', 'invoiceFooter', 'locale', 'currency'], true), ARRAY_FILTER_USE_BOTH,
            );
        }

        return new SuccessResource(PlatformUserFacade::updateCompany($company, $data), 'Company updated successfully', 200);
    }

    public function storeCompany(Request $request, string $companyId): JsonResponse|SuccessResource
    {
        $company = $this->findRootCompany($companyId);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('central.companies', 'code')
                    ->where(fn ($query) => $query->where('tenant_id', $company->id)),
            ],
            'currency' => ['nullable', 'string', 'size:3'],
            'isActive' => ['nullable', 'boolean'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
            'subdomain' => ['sometimes', 'nullable', 'string', 'max:63', 'regex:/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/'],
        ]);

        $subCompany = CompanyFacade::create($company, $data);

        return new SuccessResource(PlatformUserFacade::companyPayload($subCompany), 'Company created successfully', 201);
    }

    public function updateCompany(Request $request, string $companyId, string $subCompanyId): JsonResponse|SuccessResource
    {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'currency' => ['sometimes', 'required', 'string', 'size:3'],
            'isActive' => ['sometimes', 'boolean'],
            'timezone' => ['sometimes', 'nullable', 'string', 'max:64', 'timezone'],
        ]);

        return new SuccessResource(PlatformUserFacade::companyPayload(CompanyFacade::update($subCompany, $data)), 'Company updated successfully', 200);
    }

    public function destroyCompany(string $companyId, string $subCompanyId): JsonResponse|SuccessResource
    {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        PlatformUserFacade::deleteCompany($subCompany);

        return new SuccessResource(null, 'Company deleted successfully', 200);
    }

    public function storeFiscalYear(Request $request, string $companyId, string $subCompanyId): JsonResponse|SuccessResource
    {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'year' => ['sometimes', 'integer', 'min:2000', 'max:2100'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date'],
            'status' => ['sometimes', 'in:open,closed'],
            'isActive' => ['sometimes', 'boolean'],
        ]);

        return new SuccessResource(PlatformUserFacade::createFiscalYear($company, $subCompany, $data), 'Fiscal year created successfully', 201);
    }

    public function updateFiscalYear(
        Request $request,
        string $companyId,
        string $subCompanyId,
        string $fiscalYearId,
    ): JsonResponse|SuccessResource {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        $data = $request->validate([
            'status' => ['sometimes', 'in:open,closed'],
            'isActive' => ['sometimes', 'boolean'],
        ]);

        try {
            $fiscalYear = PlatformUserFacade::updateFiscalYear($subCompany, $fiscalYearId, $data);
        } catch (ModelNotFoundException) {
            abort(404, 'Fiscal year not found.');
        }

        return new SuccessResource($fiscalYear, 'Fiscal year updated successfully', 200);
    }

    public function updateModule(Request $request, string $companyId, string $module): JsonResponse|SuccessResource
    {
        $company = $this->findRootCompany($companyId);

        $data = $request->validate([
            'isEnabled' => ['required', 'boolean'],
        ]);

        return new SuccessResource(PlatformUserFacade::updateModule($company, $module, (bool) $data['isEnabled']), 'Module updated successfully', 200);
    }

    public function indexCompanyModules(string $companyId, string $subCompanyId): JsonResponse|SuccessResource
    {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        return new SuccessResource(CompanyApplicationFacade::listForCompany($company, $subCompany), 'Company applications fetched successfully', 200);
    }

    public function updateCompanyModule(Request $request, string $companyId, string $subCompanyId, string $module): JsonResponse|SuccessResource
    {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        $data = $request->validate([
            'isEnabled' => ['required', 'boolean'],
        ]);

        $record = CompanyApplicationFacade::setEnabled($company, $subCompany, $module, (bool) $data['isEnabled']);

        return new SuccessResource([
            'module' => $record->module,
            'companyId' => $record->company_id,
            'isEnabled' => (bool) $record->is_enabled,
        ], 'Company application updated successfully', 200);
    }

    private function findSubCompany(mixed $company, string $subCompanyId): mixed
    {
        return PlatformUserFacade::findSubCompany($company, $subCompanyId);
    }

    private function findRootCompany(string $companyId): mixed
    {
        return PlatformUserFacade::findRootCompany($companyId);
    }
}
