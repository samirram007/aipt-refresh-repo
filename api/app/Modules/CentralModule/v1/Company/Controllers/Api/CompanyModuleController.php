<?php

namespace App\Modules\CentralModule\v1\Company\Controllers\Api;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Company\Facades\CompanyApplicationFacade;
use App\Modules\CentralModule\v1\Company\Facades\CompanyFacade;
use App\Modules\CentralModule\v1\Company\Facades\TenantModuleFacade;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class CompanyModuleController extends Controller
{
    public function index(Request $request, string $company): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);
        $companyModel = $this->findCompany($context->tenantId, $tenant, $company);

        if (! $tenant) {
            abort(404, 'Company not found.');
        }

        $tenantModules = collect(TenantModuleFacade::list($tenant))->keyBy('key');
        $overrides = CompanyFacade::companyModuleOverrides((string) $companyModel->id);

        $keys = $tenantModules->keys()
            ->merge($overrides->keys())
            ->filter(fn ($key) => is_string($key) && $key !== '')
            ->unique()
            ->values();

        $modules = $keys->map(function (string $module) use ($tenantModules, $overrides) {
            $tenantModule = $tenantModules->get($module);
            $override = $overrides->get($module);
            $tenantEnabled = (bool) ($tenantModule['enabled'] ?? false);

            return [
                'key' => $module,
                'label' => (string) ($tenantModule['label'] ?? Str::headline($module)),
                'tenantEnabled' => $tenantEnabled,
                'enabled' => $override ? (bool) $override->is_enabled : $tenantEnabled,
                'default' => (bool) ($tenantModule['default'] ?? false),
            ];
        })->values()->all();

        return new SuccessResource($modules, 'Company modules fetched successfully', 200);
    }

    public function update(Request $request, string $company, string $module): JsonResponse|SuccessResource
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);
        $companyModel = $this->findCompany($context->tenantId, $tenant, $company);

        if (! $tenant) {
            abort(404, 'Company not found.');
        }

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        $key = strtolower(trim($module));

        if (! preg_match('/^[a-z0-9][a-z0-9_-]{0,49}$/', $key)) {
            abort(422, 'The module key may only contain lowercase letters, numbers, dashes and underscores.');
        }

        $record = CompanyApplicationFacade::setEnabled($tenant, $companyModel, $key, (bool) $data['enabled']);

        return new SuccessResource([
            'key' => $record->module,
            'enabled' => (bool) $record->is_enabled,
        ], 'Company module updated successfully', 200);
    }

    private function findCompany(string $tenantId, mixed $tenant, string $companyId): mixed
    {
        return CompanyFacade::findForTenant($tenantId, $companyId);
    }
}
