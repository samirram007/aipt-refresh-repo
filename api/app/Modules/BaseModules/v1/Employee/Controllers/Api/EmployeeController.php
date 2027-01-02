<?php

namespace App\Modules\BaseModules\v1\Employee\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Employee\Facades\EmployeeFacade;
use App\Modules\BaseModules\v1\Employee\Requests\EmployeeRequest;
use App\Modules\BaseModules\v1\Employee\Resources\EmployeeCollection;
use App\Modules\BaseModules\v1\Employee\Resources\EmployeeResource;
use App\Traits\ApiResponseTrait;

class EmployeeController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = EmployeeFacade::getAll();

        return new EmployeeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = EmployeeFacade::getById($id);

        return new EmployeeResource($data);
    }

    public function store(EmployeeRequest $request): SuccessResource
    {
        $data = EmployeeFacade::store($request->validated());

        return new EmployeeResource($data, $messages = 'Employee created successfully');
    }

    public function update(EmployeeRequest $request, string $id): SuccessResource
    {
        $data = EmployeeFacade::update($request->validated(), $id);

        return new EmployeeResource($data, $messages = 'Employee updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = EmployeeFacade::delete($id);

        return new SuccessResource(null, $result ? 'Employee deleted successfully' : 'Employee not found', $result ? 200 : 404);
    }
}
