<?php

namespace App\Modules\TenantModules\v1\UserRole\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\UserRole\Contracts\UserRoleServiceInterface;
use App\Modules\TenantModules\v1\UserRole\Requests\UserRoleRequest;
use App\Modules\TenantModules\v1\UserRole\Resources\UserRoleCollection;
use App\Modules\TenantModules\v1\UserRole\Resources\UserRoleResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class UserRoleController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected UserRoleServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new UserRoleCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new UserRoleResource($data);
    }

    public function store(UserRoleRequest $request): SuccessResource|JsonResponse
    {
        $data = $this->service->store($request->validated());

        if ($data) {
            return new UserRoleResource($data ?? [], $messages = 'Role assigned successfully');
        }

        return new JsonResponse([
            'status' => $data,
            'code' => 204,
            'message' => 'Role unassigned successfully',
        ]);

    }

    public function update(UserRoleRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new UserRoleResource($data, $messages = 'UserRole updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'UserRole deleted successfully' : 'UserRole not found',
        ]);
    }
}
