<?php

namespace App\Modules\BaseModules\v1\Designation\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Designation\Facades\DesignationFacade;
use App\Modules\BaseModules\v1\Designation\Requests\DesignationRequest;
use App\Modules\BaseModules\v1\Designation\Resources\DesignationCollection;
use App\Modules\BaseModules\v1\Designation\Resources\DesignationResource;
use App\Traits\ApiResponseTrait;

class DesignationController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = DesignationFacade::getAll();

        return new DesignationCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = DesignationFacade::getById($id);

        return new DesignationResource($data);
    }

    public function store(DesignationRequest $request): SuccessResource
    {
        $data = DesignationFacade::store($request->validated());

        return new DesignationResource($data, $messages = 'Designation created successfully');
    }

    public function update(DesignationRequest $request, string $id): SuccessResource
    {
        $data = DesignationFacade::update($request->validated(), $id);

        return new DesignationResource($data, $messages = 'Designation updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = DesignationFacade::delete($id);

        return new SuccessResource(null, $result ? 'Designation deleted successfully' : 'Designation not found', $result ? 200 : 404);
    }
}
