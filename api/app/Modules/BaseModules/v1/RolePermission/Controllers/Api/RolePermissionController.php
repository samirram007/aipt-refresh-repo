<?php

namespace App\Modules\BaseModules\v1\RolePermission\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\RolePermission\Facades\RolePermissionFacade;
use App\Modules\BaseModules\v1\RolePermission\Requests\RolePermissionRequest;
use App\Modules\BaseModules\v1\RolePermission\Resources\RolePermissionCollection;
use App\Modules\BaseModules\v1\RolePermission\Resources\RolePermissionResource;
use App\Traits\ApiResponseTrait;

class RolePermissionController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = RolePermissionFacade::getAll();

        return new RolePermissionCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = RolePermissionFacade::getById($id);

        return new RolePermissionResource($data);
    }

    public function store(RolePermissionRequest $request): SuccessResource
    {
        $data = RolePermissionFacade::store($request->validated());

        return new RolePermissionResource($data, $messages = 'RolePermission created successfully');
    }

    public function update(RolePermissionRequest $request, string $id): SuccessResource
    {
        $data = RolePermissionFacade::update($request->validated(), $id);

        return new RolePermissionResource($data, $messages = 'RolePermission updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = RolePermissionFacade::delete($id);

        return new SuccessResource(null, $result ? 'RolePermission deleted successfully' : 'RolePermission not found', $result ? 200 : 404);
    }
}
