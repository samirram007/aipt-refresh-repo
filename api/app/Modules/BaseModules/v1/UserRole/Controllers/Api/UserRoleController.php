<?php

namespace App\Modules\BaseModules\v1\UserRole\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\UserRole\Facades\UserRoleFacade;
use App\Modules\BaseModules\v1\UserRole\Requests\UserRoleRequest;
use App\Modules\BaseModules\v1\UserRole\Resources\UserRoleCollection;
use App\Modules\BaseModules\v1\UserRole\Resources\UserRoleResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class UserRoleController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = UserRoleFacade::getAll();

        return new UserRoleCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = UserRoleFacade::getById($id);

        return new UserRoleResource($data);
    }

    public function store(UserRoleRequest $request): SuccessResource|JsonResponse
    {
        $data = UserRoleFacade::store($request->validated());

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
        $data = UserRoleFacade::update($request->validated(), $id);

        return new UserRoleResource($data, $messages = 'UserRole updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = UserRoleFacade::delete($id);

        return new SuccessResource(null, $result ? 'UserRole deleted successfully' : 'UserRole not found', $result ? 200 : 404);
    }
}
