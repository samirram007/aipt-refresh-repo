<?php

namespace App\Modules\CentralModule\v1\Platform\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Services\CompanyAccessService;
use App\Modules\CentralModule\v1\Platform\Services\CompanyApplicationService;
use App\Modules\CentralModule\v1\Platform\Services\CompanyService;
use App\Modules\CentralModule\v1\Platform\Services\PlatformUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

class PlatformUserCompanyController extends Controller
{
    public function __construct(
        private PlatformUserService $service,
        private CompanyService $companies,
        private CompanyAccessService $access,
        private CompanyApplicationService $applications,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'status', 'plan', 'sortBy', 'sortDir', 'perPage', 'page']);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Companies fetched successfully',
            ...$this->service->listCompanies($filters),
        ]);
    }

    public function store(Request $request): JsonResponse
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
        ]);

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Company created successfully',
            'data' => $this->service->createTenant($data),
        ], 201);
    }

    public function destroy(string $companyId): JsonResponse
    {
        $company = $this->findRootCompany($companyId);

        $this->service->deleteTenant($company);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company deleted successfully',
        ]);
    }

    public function show(string $companyId): JsonResponse
    {
        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company fetched successfully',
            'data' => $this->service->companyDetail($this->findRootCompany($companyId)),
        ]);
    }

    public function update(Request $request, string $companyId): JsonResponse
    {
        $company = $this->findRootCompany($companyId);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'plan' => ['sometimes', 'required', 'string', 'max:50'],
            'status' => ['sometimes', 'required', 'string', 'max:50'],
            'fiscalYear' => ['sometimes', 'nullable', 'integer', 'min:2000', 'max:2100'],
            'ownerName' => ['sometimes', 'nullable', 'string', 'max:255'],
            'ownerEmail' => ['sometimes', 'nullable', 'email', 'max:255'],
            'settings' => ['sometimes', 'array'],
            'settings.timezone' => ['sometimes', 'nullable', 'string', 'max:64'],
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

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company updated successfully',
            'data' => $this->service->updateCompany($company, $data),
        ]);
    }

    public function storeCompany(Request $request, string $companyId): JsonResponse
    {
        $company = $this->findRootCompany($companyId);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('central.platform_companies', 'code')
                    ->where(fn ($query) => $query->where('company_id', $company->id)),
            ],
            'currency' => ['nullable', 'string', 'size:3'],
            'isActive' => ['nullable', 'boolean'],
            'subdomain' => ['sometimes', 'nullable', 'string', 'max:63', 'regex:/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/'],
        ]);

        $subCompany = $this->companies->create($company, $data);

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Company created successfully',
            'data' => $this->service->companyPayload($subCompany),
        ], 201);
    }

    public function updateCompany(Request $request, string $companyId, string $subCompanyId): JsonResponse
    {
        $company = $this->findRootCompany($companyId);

        $subCompany = PlatformCompany::query()
            ->where('company_id', $company->id)
            ->where('id', $subCompanyId)
            ->first();

        if (! $subCompany) {
            abort(404, 'Company not found.');
        }

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'currency' => ['sometimes', 'required', 'string', 'size:3'],
            'isActive' => ['sometimes', 'boolean'],
        ]);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company updated successfully',
            'data' => $this->service->companyPayload($this->companies->update($subCompany, $data)),
        ]);
    }

    public function destroyCompany(string $companyId, string $subCompanyId): JsonResponse
    {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        $this->service->deleteCompany($subCompany);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company deleted successfully',
        ]);
    }

    public function storeFiscalYear(Request $request, string $companyId, string $subCompanyId): JsonResponse
    {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        $data = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Fiscal year created successfully',
            'data' => $this->service->createFiscalYear($company, $subCompany, (int) $data['year']),
        ], 201);
    }

    public function updateFiscalYear(
        Request $request,
        string $companyId,
        string $subCompanyId,
        string $fiscalYearId,
    ): JsonResponse {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        $fiscalYear = FiscalYearRegistry::query()
            ->where('company_id', $subCompany->id)
            ->where('id', $fiscalYearId)
            ->first();

        if (! $fiscalYear) {
            abort(404, 'Fiscal year not found.');
        }

        $data = $request->validate([
            'status' => ['sometimes', 'in:open,closed'],
            'isActive' => ['sometimes', 'boolean'],
        ]);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Fiscal year updated successfully',
            'data' => $this->service->updateFiscalYear($fiscalYear, $data),
        ]);
    }

    public function updateModule(Request $request, string $companyId, string $module): JsonResponse
    {
        $company = $this->findRootCompany($companyId);

        $data = $request->validate([
            'isEnabled' => ['required', 'boolean'],
        ]);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Module updated successfully',
            'data' => $this->service->updateModule($company, $module, (bool) $data['isEnabled']),
        ]);
    }

    public function indexCompanyModules(string $companyId, string $subCompanyId): JsonResponse
    {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company applications fetched successfully',
            'data' => $this->applications->listForCompany($company, $subCompany),
        ]);
    }

    public function updateCompanyModule(Request $request, string $companyId, string $subCompanyId, string $module): JsonResponse
    {
        $company = $this->findRootCompany($companyId);
        $subCompany = $this->findSubCompany($company, $subCompanyId);

        $data = $request->validate([
            'isEnabled' => ['required', 'boolean'],
        ]);

        $record = $this->applications->setEnabled($company, $subCompany, $module, (bool) $data['isEnabled']);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Company application updated successfully',
            'data' => [
                'module' => $record->module,
                'companyId' => $record->company_id,
                'isEnabled' => (bool) $record->is_enabled,
            ],
        ]);
    }

    private function findSubCompany(Company $company, string $subCompanyId): PlatformCompany
    {
        $subCompany = PlatformCompany::query()
            ->where('company_id', $company->id)
            ->where('id', $subCompanyId)
            ->first();

        if (! $subCompany) {
            abort(404, 'Company not found.');
        }

        return $subCompany;
    }

    private function findRootCompany(string $companyId): Company
    {
        $company = Company::query()->find($companyId);

        if (! $company) {
            abort(404, 'Company not found.');
        }

        return $company;
    }
}
