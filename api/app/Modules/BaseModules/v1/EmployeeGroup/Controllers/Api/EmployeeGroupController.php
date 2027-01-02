<?php

namespace App\Modules\BaseModules\v1\EmployeeGroup\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\EmployeeGroup\Facades\EmployeeGroupFacade;
use App\Modules\BaseModules\v1\EmployeeGroup\Requests\EmployeeGroupRequest;
use App\Modules\BaseModules\v1\EmployeeGroup\Resources\EmployeeGroupCollection;
use App\Modules\BaseModules\v1\EmployeeGroup\Resources\EmployeeGroupResource;
use App\Traits\ApiResponseTrait;

class EmployeeGroupController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = EmployeeGroupFacade::getAll();

        return new EmployeeGroupCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = EmployeeGroupFacade::getById($id);

        return new EmployeeGroupResource($data);
    }

    public function store(EmployeeGroupRequest $request): SuccessResource
    {
        $data = EmployeeGroupFacade::store($request->validated());

        return new EmployeeGroupResource($data, $messages = 'EmployeeGroup created successfully');
    }

    public function update(EmployeeGroupRequest $request, string $id): SuccessResource
    {
        $data = EmployeeGroupFacade::update($request->validated(), $id);

        return new EmployeeGroupResource($data, $messages = 'EmployeeGroup updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = EmployeeGroupFacade::delete($id);

        return new SuccessResource(null, $result ? 'EmployeeGroup deleted successfully' : 'EmployeeGroup not found', $result ? 200 : 404);
    }
}
