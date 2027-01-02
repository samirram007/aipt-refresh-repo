<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\GstRegistrationType\Facades\GstRegistrationTypeFacade;
use App\Modules\CentralModule\v1\GstRegistrationType\Requests\GstRegistrationTypeRequest;
use App\Modules\CentralModule\v1\GstRegistrationType\Resources\GstRegistrationTypeCollection;
use App\Modules\CentralModule\v1\GstRegistrationType\Resources\GstRegistrationTypeResource;
use App\Traits\ApiResponseTrait;

class GstRegistrationTypeController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = GstRegistrationTypeFacade::getAll();

        return new GstRegistrationTypeCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = GstRegistrationTypeFacade::getById($id);

        return new GstRegistrationTypeResource($data);
    }

    public function store(GstRegistrationTypeRequest $request): SuccessResource
    {
        $data = GstRegistrationTypeFacade::store($request->validated());

        return new GstRegistrationTypeResource($data, $messages = 'GstRegistrationType created successfully');
    }

    public function update(GstRegistrationTypeRequest $request, string $id): SuccessResource
    {
        $data = GstRegistrationTypeFacade::update($request->validated(), $id);

        return new GstRegistrationTypeResource($data, $messages = 'GstRegistrationType updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = GstRegistrationTypeFacade::delete($id);

        return new SuccessResource(null, $result ? 'GstRegistrationType deleted successfully' : 'GstRegistrationType not found', $result ? 200 : 404);
    }
}
