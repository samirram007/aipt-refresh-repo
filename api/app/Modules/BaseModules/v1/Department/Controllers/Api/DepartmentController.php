<?php

namespace App\Modules\BaseModules\v1\Department\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Department\Facades\DepartmentFacade;
use App\Modules\BaseModules\v1\Department\Requests\DepartmentRequest;
use App\Modules\BaseModules\v1\Department\Resources\DepartmentCollection;
use App\Modules\BaseModules\v1\Department\Resources\DepartmentResource;
use App\Traits\ApiResponseTrait;

class DepartmentController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = DepartmentFacade::getAll();

        return new DepartmentCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = DepartmentFacade::getById($id);

        return new DepartmentResource($data);
    }

    public function store(DepartmentRequest $request): SuccessResource
    {
        $data = DepartmentFacade::store($request->validated());

        return new DepartmentResource($data, $messages = 'Department created successfully');
    }

    public function update(DepartmentRequest $request, string $id): SuccessResource
    {
        $data = DepartmentFacade::update($request->validated(), $id);

        return new DepartmentResource($data, $messages = 'Department updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = DepartmentFacade::delete($id);

        return new SuccessResource(null, $result ? 'Department deleted successfully' : 'Department not found', $result ? 200 : 404);
    }
}
