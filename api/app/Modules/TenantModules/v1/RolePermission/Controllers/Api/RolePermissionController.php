<?php

namespace App\Modules\TenantModules\v1\RolePermission\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\RolePermission\Contracts\RolePermissionServiceInterface;
use App\Modules\TenantModules\v1\RolePermission\Requests\RolePermissionRequest;
use App\Modules\TenantModules\v1\RolePermission\Resources\RolePermissionCollection;
use App\Modules\TenantModules\v1\RolePermission\Resources\RolePermissionResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class RolePermissionController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected RolePermissionServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new RolePermissionCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new RolePermissionResource($data);
    }

    public function store(RolePermissionRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new RolePermissionResource($data, $messages = 'RolePermission created successfully');
    }

    public function update(RolePermissionRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new RolePermissionResource($data, $messages = 'RolePermission updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'RolePermission deleted successfully' : 'RolePermission not found',
        ]);
    }
}
