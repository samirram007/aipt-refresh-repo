<?php

namespace App\Modules\CentralModule\v1\Tenant\Controllers\Api;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Services\TenantModuleService;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;

class TenantModuleController extends Controller
{
    public function __construct(private TenantModuleService $modules) {}

    public function index(Request $request): JsonResponse
    {
        $tenant = $this->tenant($request);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Modules fetched successfully',
            'data' => $this->modules->list($tenant),
        ]);
    }

    public function update(Request $request, string $module): JsonResponse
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

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Module updated successfully',
            'data' => $this->modules->update($tenant, $key, (bool) $data['enabled']),
        ]);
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
