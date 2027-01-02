<?php

namespace App\Modules\BaseModules\v1\LeaveType\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\LeaveType\Facades\LeaveTypeFacade;
use App\Modules\BaseModules\v1\LeaveType\Requests\LeaveTypeRequest;
use App\Modules\BaseModules\v1\LeaveType\Resources\LeaveTypeCollection;
use App\Modules\BaseModules\v1\LeaveType\Resources\LeaveTypeResource;
use App\Traits\ApiResponseTrait;

class LeaveTypeController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = LeaveTypeFacade::getAll();

        return new LeaveTypeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = LeaveTypeFacade::getById($id);

        return new LeaveTypeResource($data);
    }

    public function store(LeaveTypeRequest $request): SuccessResource
    {
        $data = LeaveTypeFacade::store($request->validated());

        return new LeaveTypeResource($data, $messages = 'LeaveType created successfully');
    }

    public function update(LeaveTypeRequest $request, string $id): SuccessResource
    {
        $data = LeaveTypeFacade::update($request->validated(), $id);

        return new LeaveTypeResource($data, $messages = 'LeaveType updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = LeaveTypeFacade::delete($id);

        return new SuccessResource(null, $result ? 'LeaveType deleted successfully' : 'LeaveType not found', $result ? 200 : 404);
    }
}
