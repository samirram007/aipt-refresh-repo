<?php

namespace App\Modules\CentralModule\v1\Tenant\Controllers\Api;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Company\Facades\CompanyFacade;
use App\Modules\CentralModule\v1\Company\Facades\TenantModuleFacade;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;

class TenantModuleController extends Controller
{
    public function index(Request $request): JsonResponse|SuccessResource
    {
        $tenant = $this->tenant($request);

        return new SuccessResource(TenantModuleFacade::list($tenant), 'Modules fetched successfully', 200);
    }

    public function update(Request $request, string $module): JsonResponse|SuccessResource
    {
        $tenant = $this->tenant($request);

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        $key = strtolower(trim($module));

        if (! preg_match('/^[a-z0-9][a-z0-9_-]{0,49}$/', $key)) {
            throw ValidationException::withMessages([
                'module' => ['The module key may only contain lowercase letters, numbers, dashes and underscores.'],
            ]);
        }

        return new SuccessResource(TenantModuleFacade::update($tenant, $key, (bool) $data['enabled']), 'Module updated successfully', 200);
    }

    private function tenant(Request $request): Company
    {
        $context = TenantContext::fromRequest($request);
        $tenant = CompanyFacade::resolveTenant($context->tenantId);

        if (! $tenant) {
            abort(404, 'Company not found.');
        }

        return $tenant;
    }
}
