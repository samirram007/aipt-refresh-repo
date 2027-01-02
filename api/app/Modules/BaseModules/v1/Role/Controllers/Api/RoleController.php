<?php

namespace App\Modules\BaseModules\v1\Role\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Role\Facades\RoleFacade;
use App\Modules\BaseModules\v1\Role\Requests\RoleRequest;
use App\Modules\BaseModules\v1\Role\Resources\RoleCollection;
use App\Modules\BaseModules\v1\Role\Resources\RoleResource;
use App\Traits\ApiResponseTrait;

class RoleController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {

        $data = RoleFacade::getAll();

        return new RoleCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = RoleFacade::getById($id);

        return new RoleResource($data);
    }

    public function store(RoleRequest $request): SuccessResource
    {
        $data = RoleFacade::store($request->validated());

        return new RoleResource($data, $messages = 'Role created successfully');
    }

    public function update(RoleRequest $request, string $id): SuccessResource
    {
        $data = RoleFacade::update($request->validated(), $id);

        return new RoleResource($data, $messages = 'Role updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = RoleFacade::delete($id);

        return new SuccessResource(null, $result ? 'Role deleted successfully' : 'Role not found', $result ? 200 : 404);
    }
}
