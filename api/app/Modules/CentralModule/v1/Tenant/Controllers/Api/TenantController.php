<?php

namespace App\Modules\CentralModule\v1\Tenant\Controllers\Api;

use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Tenant\Facades\TenantFacade;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use App\Modules\CentralModule\v1\Tenant\Requests\TenantRequest;
use App\Modules\CentralModule\v1\Tenant\Resources\TenantCollection;
use App\Modules\CentralModule\v1\Tenant\Resources\TenantResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class TenantController extends Controller
{
    public function index(): SuccessCollection
    {
        $tenants = Tenant::query()->orderBy('name')->get();

        return new TenantCollection($tenants);
    }

    public function show(string $id): SuccessResource|JsonResponse
    {
        $tenant = TenantFacade::getTenantById($id);

        if (! $tenant) {
            return $this->notFound();
        }

        return new TenantResource($tenant, 'Tenant fetched successfully');
    }

    public function store(TenantRequest $request): SuccessResource
    {
        $tenant = TenantFacade::createTenant($request->validated());

        return new TenantResource($tenant, 'Tenant created successfully');
    }

    public function update(TenantRequest $request, string $id): SuccessResource|JsonResponse
    {
        $tenant = TenantFacade::updateTenant($id, $request->validated());

        if (! $tenant) {
            return $this->notFound();
        }

        return new TenantResource($tenant, 'Tenant updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        if (! TenantFacade::deleteTenant($id)) {
            return $this->notFound();
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Tenant deleted successfully',
        ]);
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'status' => false,
            'code' => 404,
            'message' => 'Tenant not found.',
        ], 404);
    }
}
